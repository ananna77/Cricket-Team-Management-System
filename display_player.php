<html>
    <head>
        <title>Players Registration Records</title>
        <style>
            @import url("https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap");

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: "Open Sans", sans-serif;
            }
            .topnav {
                background-color: linear-gradient(to bottom, #042c01 23%, #14a078 95%);
                overflow: hidden;
            }

            /* Style the links inside the navigation bar */
            .topnav a {
                float: right;
                color: #f2f2f2;
                text-align: center;
                padding: 20px 15px;
                text-decoration: none;
                font-size: 17px;
            }

            /* Change the color of links on hover */
            .topnav a:hover {
                background-color: #ddd;
                color: black;
            }

            /* Add a color to the active/current link */
            .topnav a.active {
                background-color: rgb(5, 114, 3);
                color: white;
            }

            #player {
                font-family: Arial, Helvetica, sans-serif;
                border-collapse: collapse;
                width: 100%;
                text-align: center;
            }
            #player td, #player th {
                border: 1px solid #ddd;
                padding: 18px;
                background-color: white;
            }
            #player th {
                padding-top: 18px;
                padding-bottom: 18px;
                text-align: center;
                background-color: rgb(5, 114, 3);
                color: white;
            }
            .header {
                text-align: center;
                padding: 5px;
                background: linear-gradient(to bottom, #042c01 23%, #14a078 95%);
                color: white;
                font-size: 15px;
                max-width: 100%;
                margin: auto;
            }
            .search-bar {
                margin: 20px 0;
                text-align: left;
            }
            .search-input {
                padding: 10px;
                font-size: 16px;
                width: 30%;
                border: 1px solid #ddd;
                border-radius: 5px;
                margin-left: 20px;
            }
            .search-button {
                padding: 10px 15px;
                font-size: 16px;
                border: none;
                background-color: rgb(24, 114, 8);
                color: white;
                border-radius: 5px;
                cursor: pointer;
            }
            .search-button:hover {
                background-color: #3e8e41;
            }
            body {
                height: 100vh;
                width: 90%;
                background: linear-gradient(to bottom, #042c01 23%, #14a078 95%);
                background-blend-mode: multiply;
                margin-left: auto;
                margin-right: auto;
            }
            img {
                display: block;
                margin-left: auto;
                margin-right: auto;
                width: 17%;
            }
        </style>
    </head>
    <body>
        
        <div class="topnav">
            <a href="scorers.php">Scores</a>
            <a href="contract.php">Contracts</a>
            <a href="Teams.php">Teams</a>
            <a href="awards.php">Awards</a>
            <a href="match.php">Match Schedule</a>
            <a class="active" href="homepage.html">Home</a>
        </div>

        <div class="search-bar">
            <form action="" method="GET">
                <input type="text" name="search" class="search-input" placeholder="Search by player name">
                <button type="submit" class="search-button">Search</button>
            </form>
        </div>

        <div class="header">
            <h2>Player Info</h2>
        </div>

        <table id="player" border='2' align="center">
            <tr>
                <th>Player ID</th>
                <th>Player Name</th>
                <th>Player Age</th>
                <th>Nationality</th>
                <th>Degree</th>
                <th>Institute</th>
                <th>Passing Year</th>
                <th>Address</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Success</th>
            </tr>

            <?php 
                include ('connect.php');
                error_reporting(0);
                $query = "SELECT * FROM `player`";

                if (isset($_GET['search'])) {
                    $search = $_GET['search'];
                    $query .= " WHERE `Player_Name` LIKE '%$search%'";
                }

                $data = mysqli_query($conn, $query);
                $total = mysqli_num_rows($data);

                if ($total != 0) {
                    while ($result = mysqli_fetch_assoc($data)) {
                        echo "
                        <tr>
                            <td>".$result['Player_Id']."</td>
                            <td>".$result['Player_Name']."</td>
                            <td>".$result['Age']."</td>
                            <td>".$result['Nationality']."</td>
                            <td>".$result['Degree']."</td>
                            <td>".$result['Institute']."</td>
                            <td>".$result['Passing_Year']."</td>
                            <td>".$result['Address']."</td>
                            <td>".$result['Email']."</td>
                            <td>".$result['Phone']."</td>
                            <td>".$result['Success']."</td>
                        </tr>";
                    }
                }
            ?>
        </table>
        
        <div class="img">
            <img src="cricket2.png" alt="cartoon image" />
        </div>
        
    </body>
</html>
