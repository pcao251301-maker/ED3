<?php
require_once __DIR__.'/utils/Security.php';
require_once __DIR__.'/utils/SimpleLogger.php';
require_once __DIR__.'/persistence/Database.php';
require_once __DIR__.'/persistence/entity/ModuleRecord.php';
require_once __DIR__.'/persistence/repository/ModuleRepository.php';
require_once __DIR__.'/controller/ModuleController.php';
require_once __DIR__.'/controller/AuthController.php';
require_once __DIR__.'/FrontController.php';
$modules=require __DIR__.'/../config/modules.php';
$frontController=new FrontController($modules);
