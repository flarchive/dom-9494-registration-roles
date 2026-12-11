<?php
namespace NuovaCaptur\RegistrationRoles;
use Flarum\Foundation\ValidationException;
use Flarum\Group\Group;
use Flarum\Locale\Translator;
use Flarum\Settings\SettingsRepositoryInterface;
use Flarum\User\Event\Saving;
use Flarum\User\Event\GroupsChanged;
use Flarum\User\User;
final class AssignRoles {
 public function __construct(private SettingsRepositoryInterface $settings, private Translator $translator) {}
 public static function parse(string $value): array {
  if ($value === '') return [];
  if (!preg_match('/^[1-9][0-9]{0,8}(,[1-9][0-9]{0,8})*$/D', $value)) throw new \InvalidArgumentException('Invalid group list');
  return array_values(array_unique(array_map('intval', explode(',', $value))));
 }
 public function handle(Saving $event): void {
  $user = $event->user;
  $actor = $event->actor;
  $creating = !$user->exists;
  $attrs = $event->data['attributes'] ?? [];
  $key = 'ncRegistrationRoles';
  if ($creating && !$actor->isGuest() && !array_key_exists($key, $attrs)) return;
  if (!$creating && (!array_key_exists($key,$attrs) || $actor->id !== $user->id)) return;
  try { $configured = self::parse((string)$this->settings->get('nuovacaptur-roles.allowed','')); }
  catch (\InvalidArgumentException) { $configured = []; }
  // Only public custom groups with no explicit permissions may be self-assigned.
  $allowed = Group::query()->whereIn('id',$configured)->where('id','>',4)->where('is_hidden',false)->whereDoesntHave('permissions')->pluck('id')->map(static fn($id)=>(int)$id)->all();
  if (!$allowed && !array_key_exists($key,$attrs)) return;
  try {
   $raw = $attrs[$key] ?? '';
   if (!is_string($raw)) throw new \InvalidArgumentException();
   $chosen = self::parse($raw);
  } catch (\InvalidArgumentException) { throw new ValidationException([$key=>$this->translator->trans('nuovacaptur-registration-roles.api.invalid')]); }
  if (array_diff($chosen,$allowed)) throw new ValidationException([$key=>$this->translator->trans('nuovacaptur-registration-roles.api.forbidden')]);
  if (count($chosen)>1 && !$this->settings->get('nuovacaptur-roles.multiple')) throw new ValidationException([$key=>$this->translator->trans('nuovacaptur-registration-roles.api.single')]);
  if ($allowed && !$chosen && $this->settings->get('nuovacaptur-roles.required')) throw new ValidationException([$key=>$this->translator->trans('nuovacaptur-registration-roles.api.required')]);
  $old = $creating ? [] : $user->groups()->get()->all();
  $user->raise(new GroupsChanged($user,$old));
  $user->afterSave(static function(User $saved) use ($allowed,$chosen) {
   // Recheck permissions before writing; never modify unrelated groups.
   $safe = Group::query()->whereIn('id',$allowed)->where('id','>',4)->where('is_hidden',false)->whereDoesntHave('permissions')->pluck('id')->map(static fn($id)=>(int)$id)->all();
   $saved->groups()->detach(array_diff($safe,$chosen));
   $saved->groups()->syncWithoutDetaching(array_intersect($safe,$chosen));
   $saved->unsetRelation('groups');
  });
 }
}
