<html>
    <head>
        <title>Score Updates</title>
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

            #score {
                font-family: Arial, Helvetica, sans-serif;
                border-collapse: collapse;
                width: 100%;
                text-align: center;
            }

            #score td, #score th {
                border: 1px solid #ddd;
                padding: 18px;
                background-color: white;
            }

            #score th {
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
                margin-left: 20px;
            }

            .search-input {
                padding: 10px;
                font-size: 16px;
                width: 30%;
                border: 1px solid #ddd;
                border-radius: 5px;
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

            .grid-container {
                display: grid;
                place-items: center;
                height: 5px;
            }

            .button:hover {
                background-color: #3e8e41;
            }

            .button:active {
                background-color: #3e8e41;
                box-shadow: 0 5px #d8d8d8;
                transform: translateY(4px);
            }

            .button {
                display: inline-block;
                padding: 10px 20px;
                font-size: 15px;
                cursor: pointer;
                text-align: center;
                text-decoration: none;
                outline: none;
                color: #ffffff;
                background-color: rgb(24, 114, 8);
                border: none;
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
                <input type="text" name="search" class="search-input" placeholder="Search by scorer name">
                <button type="submit" class="search-button">Search</button>
            </form>
        </div>
        
        <div class="header">
            <h2>Score Updates</h2>
        </div>
        
        <table id="score" border='2' align="center">
            <tr>
                <th>Scorer Id</th>
                <th>Scorer Name</th>
                <th>Match Id</th>
                <th>Club Id</th>
                <th>Club Name</th>
                <th>Team Id</th>
                <th>Team Name</th>
                <th>No of Wickets</th>
                <th>No of Runs</th>
            </tr>
            
            <?php 
            include ('connect.php');
            error_reporting(0);
            $query= "SELECT * FROM `scores`";

            if (isset($_GET['search'])) {
                $search = $_GET['search'];
                $query .= " WHERE `Scorer_Name` LIKE '%$search%'";
            }

            $data = mysqli_query($conn, $query);
            $total = mysqli_num_rows($data);

            if ($total != 0) {
                while ($result = mysqli_fetch_assoc($data)) {
                    echo "
                    <tr>
                        <td>".$result['Scorer_Id']."</td>
                        <td>".$result['Scorer_Name']."</td>
                        <td>".$result['Match_Id']."</td>
                        <td>".$result['Club_Id']."</td>
                        <td>".$result['Club_Name']."</td>
                        <td>".$result['Team_Id']."</td>
                        <td>".$result['Team_Name']."</td>
                        <td>".$result['No_of_Wickets']."</td>
                        <td>".$result['No_of_Runs']."</td>
                    </tr>";
                }
            }
            ?>
        </table>

        <div class="img">
            <img src="cricket2.png" alt="cartoon image" />
        </div>
        
        <div class="grid-container">
            <button type="submit" class="button" onclick="document.location='homepage.html'">Go back</button>
        </div>
    </body>
</html>
