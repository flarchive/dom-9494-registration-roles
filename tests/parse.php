<?php
require __DIR__.'/../src/AssignRoles.php';
use NuovaCaptur\RegistrationRoles\AssignRoles;
foreach ([''=>[], '5'=>[5], '5,6,5'=>[5,6]] as $input=>$expected) { if (AssignRoles::parse((string)$input)!==$expected) throw new RuntimeException('Unexpected result'); }
foreach (['-5','5,','1.5','05','5, 6','5 OR 1=1'] as $input) { try { AssignRoles::parse($input); } catch (InvalidArgumentException) { continue; } throw new RuntimeException('Accepted invalid input'); }
echo "9 parser checks passed\n";
