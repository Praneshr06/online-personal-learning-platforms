<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css"> <!-- External CSS (if needed) -->
    <style>
        /* Table Styling */
        .table-responsive {
            margin-top: 20px;
        }

        /* Announcement Styling */
        .announcement {
            margin: 20px 0 30px 0; /* Added bottom margin */
            padding: 10px;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 50%;
        }

        textarea {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #fff;
            resize: none;
        }

        /* Fixed Play Game Button */
        .game-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: rgb(28, 109, 240);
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
            background-color: rgb(10, 123, 138);
            transform: scale(1.1);
            box-shadow: 2px 2px 15px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body>

    <h1><?php echo $title; ?></h1>

    <?php
    // Database connection
    $servername = "localhost";  
    $username = "root";         
    $password = "";             
    $dbname = "dbcaiwl";        

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch the latest uploaded call link
    $sql = "SELECT description FROM calls ORDER BY created_at DESC LIMIT 1";
    $result = $conn->query($sql);

    $latestCallLink = "";
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
       $latestCallLink = $row["description"];
    }

    $conn->close();
    ?>
    

    <!-- Announcement Section (Moved to Bottom) -->
    <div class="announcement">
        <h3>📢 Announcement</h3>
        <?php if (!empty($latestCallLink)) : ?>
            <p>Join the live session: <a href="<?php echo htmlspecialchars($latestCallLink); ?>" target="_blank"><?php echo htmlspecialchars($latestCallLink); ?></a></p>
        <?php else : ?>
            <p>No session link available.</p>
        <?php endif; ?>
    </div>


    <!-- Lesson Section -->
    <div class="col-lg-6">
        <h3>PDF</h3>
        <div class="table-responsive">
            <table id="example" class="table table-bordered">
                <thead>
                    <tr>
                        <th width="2%">S.No</th>
                        <th>Chapter</th>
                        <th>Title</th> 
                        <th width="2%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * FROM tbllesson WHERE Category='Docs'";
                    $mydb->setQuery($sql);
                    $cur = $mydb->loadResultList();
                    foreach ($cur as $result) {
                        echo '<tr>';
                        echo '<td></td>';
                        echo '<td>'.$result->LessonChapter.'</td>';
                        echo '<td>'.$result->LessonTitle.'</td>';
                        echo '<td><a href="index.php?q=viewpdf&id='.$result->LessonID.'" class="btn btn-xs btn-info"><i class="fa fa-info"></i> View File</a></td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-6">
        <h3>VIDEO</h3>
        <div class="table-responsive">
            <table id="example2" class="table table-bordered">
                <thead>
                    <tr>
                        <th width="2%">S.No</th>
                        <th>Description</th>
                        <th width="2%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * FROM tbllesson WHERE Category='Video'";
                    $mydb->setQuery($sql);
                    $cur = $mydb->loadResultList();
                    foreach ($cur as $result) {
                        echo '<tr>';
                        echo '<td></td>';
                        echo '<td>'.$result->LessonTitle.'</td>'; 
                        echo '<td><a href="index.php?q=playvideo&id='.$result->LessonID.'" class="btn btn-xs btn-info"><i class="fa fa-play"></i> Play Video</a></td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- Fixed Play Game Button at Bottom Right Corner -->
    <a href="g.html">
        <button class="game-button">🎮 Play Game</button>
    </a>

</body>
</html>