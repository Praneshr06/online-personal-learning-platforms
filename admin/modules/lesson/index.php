<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lesson</title>
    <link rel="stylesheet" href="style.css"> <!-- External CSS (if needed) -->
    <style>
        /* Table Styling */
        .table-responsive {
            margin-top: 20px;
        }

        /* Fixed Play Game Button */
        .game-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color:rgb(28, 109, 240);
            color: white;
            padding: 12px 18px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            border-radius: 8px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
            transition: 0.3s;
        }

        .game-button:hover {
            background-color:rgb(10, 123, 138);
            transform: scale(1.1);
            box-shadow: 2px 2px 15px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body>
<?php
require_once("../../../include/initialize.php");
if(!isset($_SESSION['USERID'])){
	redirect(web_root."admin/index.php");
}

$view = (isset($_GET['view']) && $_GET['view'] != '') ? $_GET['view'] : '';
 $header=$view; 
switch ($view) {
	case 'list' :
		$content    = 'list.php';		
		break;

	case 'add' :
		$content    = 'add.php';		
		break;

	case 'edit' :
		$content    = 'edit.php';		
		break;
    case 'playvideo' :
 		$title="Play Video"; 
		$content    = 'playvideo.php';		
		break;
    case 'viewpdf' :
 		$title="View File"; 
		$content    = 'viewpdf.php';		
		break;
    case 'uploadfile' :
		$content    = 'uploadfiles.php';		
		break;

	default :
		$content    = 'list.php';		
}
require_once("../../navigation/navigations.php");
?>
  
  <a href="vedio.php">
        <button class="game-button">Create Call</button>
    </a>
	</body>
</html>