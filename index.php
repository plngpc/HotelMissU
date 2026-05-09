<?php
session_start();
chdir(__DIR__);
require_once 'config/database.php';

spl_autoload_register(function ($class) {
    $paths = ['app/controllers/', 'app/models/'];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$page   = $_GET['page']   ?? 'home';
$action = $_GET['action'] ?? 'index';

switch ($page) {
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;

    case 'profile':
        $controller = new ProfileController();
        $controller->index();
        break;

    case 'reservation':
        $controller = new ReservationController();
        if ($action === 'store')        { $controller->store();   }
        elseif ($action === 'success')  { $controller->success(); }
        else                            { $controller->index();   }
        break;

    case 'contact':
        $controller = new ContactController();
        if ($action === 'store') { $controller->store(); }
        else                     { $controller->index(); }
        break;

    case 'admin':
        $controller = new AdminController();
        if ($action === 'login')            { $controller->login();        }
        elseif ($action === 'logout')       { $controller->logout();       }
        elseif ($action === 'dashboard')    { $controller->dashboard();    }
        elseif ($action === 'reservations') { $controller->reservations(); }
        elseif ($action === 'updateStatus') { $controller->updateStatus(); }
        elseif ($action === 'rooms')        { $controller->rooms();        }
        elseif ($action === 'addRoom')      { $controller->addRoom();      }
        elseif ($action === 'editRoom')     { $controller->editRoom();     }
        elseif ($action === 'deleteRoom')   { $controller->deleteRoom();   }
        elseif ($action === 'guests')       { $controller->guests();       }
        elseif ($action === 'contacts')     { $controller->contacts();     }
        else                                { $controller->login();        }
        break;

    default:
        $controller = new HomeController();
        $controller->index();
}
?>