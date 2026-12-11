<?php
use Flarum\Extend;
use Flarum\Api\Resource\UserResource;
use Flarum\Api\Schema\Str;
use Flarum\Api\Context;
use Flarum\User\User;
use Flarum\User\Event\Saving;
use NuovaCaptur\RegistrationRoles\AssignRoles;
return [
 new Extend\Locales(__DIR__.'/locale'),
 (new Extend\Frontend('forum'))->js(__DIR__.'/js/dist/forum.js'),
 (new Extend\Frontend('admin'))->js(__DIR__.'/js/dist/admin.js'),
 (new Extend\Settings())
  ->default('nuovacaptur-roles.allowed', '')
  ->default('nuovacaptur-roles.required', '0')
  ->default('nuovacaptur-roles.multiple', '0')
  ->serializeToForum('ncRolesAllowed','nuovacaptur-roles.allowed')
  ->serializeToForum('ncRolesRequired','nuovacaptur-roles.required','boolval')
  ->serializeToForum('ncRolesMultiple','nuovacaptur-roles.multiple','boolval'),
 (new Extend\ApiResource(UserResource::class))->fields(static function () {
  return [Str::make('ncRegistrationRoles')->hidden()->writable(static fn(User $user, Context $context) => $context->creating() || $context->getActor()->id === $user->id)->set(static function () {})];
 }),
 (new Extend\Event())->listen(Saving::class, AssignRoles::class),
];
