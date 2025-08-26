<?php
include "db.php";
include "config.php";
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
    <title></title>
</head>
<body>
    <header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./index.php">Queries</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="./index2.php">Procedures & Functions</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
    </header>
    <div class="questions">
        <h4>1. Showing all events in the last X weeks</h4>
        <h4>2. Displaying the active events and the client who ordered</h4>
        <h4>3. Introducing events that lack waiters and cooks</h4>
        <h4>4. Introducing repeat customers</h4>
        <h4>5. Showing income X months back</h4>
    </div>
    <a href="./index.php" class="shift"><button type="button" class="btn btn-outline-primary">Restart</button></a>
    <?php
    if (!empty($_GET["actionNum"])) {
        if ($_GET["actionNum"] == "1") {
            echo '<form action="#" method="get" class="questionForm">';
            echo    '<div class="mb-3">';
            echo        '<label class="form-label">Enter the number of weeks:</label>';
            echo        '<input type="text" class="form-control" name="weeksNum" value="';
            if (!empty($_GET["weekNum"])) {
                echo $_GET["weekNum"];
            }
            echo '">';
            echo        '<input type="hidden" class="form-control" name="actionNum" value="1">';
            echo    '</div>';
            echo    '<button type="submit" class="btn btn-primary landing-btn save-account-btn">enter</button>';
            echo '</form>';
            if (!empty($_GET["weeksNum"])) {
                $query1 = "SELECT * FROM team35_order AS o WHERE o.date between date_sub(now(), INTERVAL " . $_GET["weeksNum"] . " WEEK) and now();";
                $result = mysqli_query($connection, $query1);
                if (!$result) {
                    die("DB query failed.");
                }
                echo '<main class="shift">
                <h1>Results: </h1>
                <h3>All events in the last '. $_GET["weeksNum"] .' weeks:</h3>
                <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Date</th>
                        <th scope="col">Total Price</th>
                        <th scope="col">Num of guests</th>
                        <th scope="col">Num of waitress</th>
                        <th scope="col">Num of cooks</th>
                        </tr>
                    </thead>
                    <tbody>';
                while($row1 = mysqli_fetch_assoc($result)){
                    echo ' <tr>
                    <th scope="row">'.$row1["order_id"].'</th>
                    <td>'.$row1["date"].'</td>
                    <td>'.$row1["total_price"].'</td>
                    <td>'.$row1["num_of_guests"].'</td>
                    <td>'.$row1["num_of_waitress"].'</td>
                    <td>'.$row1["num_of_cooks"].'</td>
                  </tr>';
                }
                echo '</tbody>
                    </main>';
            }
        }
        if ($_GET["actionNum"] == "2") {
            $query2 = "SELECT o.order_id, o.date, t.type_name as type,
            e.employee_first_name as salesman_first_name, e.employee_last_name as salesman_last_name,
            e.employee_tel_num as salesman_tel_num, o.total_price, o.num_of_guests,
            o.num_of_waitress, o.num_of_cooks, c.customer_first_name, c.customer_last_name,
            c.customer_tel_num, a.city_name, a.street_name, a.number from team35_order as o 
            inner join team35_customer as c using(customer_id)
            inner join team35_address as a using(address_id)
            inner join team35_type as t using(type_id)
            inner join team35_employee as e on o.salesman_id = e.employee_id 
            where o.date >= now()";

            $result = mysqli_query($connection, $query2);
            if (!$result) {
                die("DB query failed.");
            }

            echo '<main class="shift">
                <h1>Results: </h1>
                <h3>Displaying the active events and the client who ordered:</h3>
                <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Date</th>
                        <th scope="col">Type</th>
                        <th scope="col">Total price</th>
                        <th scope="col">Client name</th>
                        <th scope="col">Client Adress</th>
                        <th scope="col">Client Phone</th>
                        </tr>
                    </thead>
                    <tbody>';
                while($row2 = mysqli_fetch_assoc($result)){
                    echo ' <tr>
                    <th scope="row">'.$row2["order_id"].'</th>
                    <td>'.$row2["date"].'</td>
                    <td>'.$row2["type"].'</td>
                    <td>'.$row2["total_price"].'</td>
                    <td>'.$row2["customer_first_name"].' '.$row2["customer_last_name"].'</td>
                    <td>'.$row2["street_name"].' '.$row2["number"].', '.$row2["city_name"].'</td>
                    <td>'.$row2["customer_tel_num"].'</td>
                  </tr>';
                }
                echo '</tbody>
                    </main>';
        }
        if ($_GET["actionNum"] == "3") {
            $query3 = "SELECT o.order_id, o.date, o.num_of_waitress, o.num_of_cooks, w.waitress_placed, c.cooks_placed from team35_order as o
            left join (select order_id, count(employee_id) as waitress_placed from team35_order as s
            inner join team35_placement as p using(order_id)
            inner join team35_employee as e using(employee_id)
            where role_id = 2
            group by order_id) as w using(order_id)
            left join (select order_id, count(employee_id) as cooks_placed from team35_order as s
            inner join team35_placement as p using(order_id)
            inner join team35_employee as e using(employee_id)
            where role_id = 3
            group by order_id) as c using(order_id)
            where w.waitress_placed < o.num_of_waitress or c.cooks_placed < o.num_of_cooks;";

            $result = mysqli_query($connection, $query3);
            if (!$result) {
                die("DB query failed.");
            }

            echo '<main class="shift">
                <h1>Results: </h1>
                <h3>Displaying the active events and the client who ordered:</h3>
                <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Date</th>
                        <th scope="col">Number of required waitress</th>
                        <th scope="col">Number of required cooks</th>
                        <th scope="col">Number of placed waitress</th>
                        <th scope="col">Number of placed cooks</th>
                        </tr>
                    </thead>
                    <tbody>';
                while($row3 = mysqli_fetch_assoc($result)){
                    echo ' <tr>
                    <th scope="row">'.$row3["order_id"].'</th>
                    <td>'.$row3["date"].'</td>
                    <td>'.$row3["num_of_waitress"].'</td>
                    <td>'.$row3["num_of_cooks"].'</td>
                    <td>'; if(!empty($row3["waitress_placed"])){echo $row3["waitress_placed"]; } else echo '0'; echo '</td>
                    <td>'; if(!empty($row3["cooks_placed"])){echo $row3["cooks_placed"]; } else echo '0'; echo '</td>
                  </tr>';
                }
                echo '</tbody>
                    </main>';

        }
        if ($_GET["actionNum"] == "4") {
            $query4     = "SELECT customer_first_name, customer_last_name, customer_tel_num , count(*) as num_of_orders from team35_customer
            inner join team35_order using(customer_id)
            group by customer_id having count(*) > 1";

            $result = mysqli_query($connection, $query4);
            if (!$result) {
                die("DB query failed.");
            }

            echo '<main class="shift">
                <h1>Results: </h1>
                <h3>Displaying the active events and the client who ordered:</h3>
                <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">First Name</th>
                        <th scope="col">Last Name</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Number of orders</th>
                        </tr>
                    </thead>
                    <tbody>';
                while($row4 = mysqli_fetch_assoc($result)){
                    echo ' <tr>
                    <th scope="row">'.$row4["customer_first_name"].'</th>
                    <td>'.$row4["customer_last_name"].'</td>
                    <td>'.$row4["customer_tel_num"].'</td>
                    <td>'.$row4["num_of_orders"].'</td>
                  </tr>';
                }
                echo '</tbody>
                    </main>';

            $row4 = mysqli_fetch_assoc($result);
        }
        if ($_GET["actionNum"] == "5") {
            echo '<form action="#" method="get" class="questionForm">';
            echo    '<div class="mb-3">';
            echo        '<label class="form-label">Enter the number of months:</label>';
            echo        '<input type="text" class="form-control" name="monthsNum" value="';
            if (!empty($_GET["monthNum"])) {
                echo $_GET["monthNum"];
            }
            echo '">';
            echo        '<input type="hidden" class="form-control" name="actionNum" value="5">';

            echo    '</div>';
            echo    '<button type="submit" class="btn btn-primary landing-btn save-account-btn">enter</button>';
            echo '</form>';
            if (!empty($_GET["monthsNum"])) {
                $months = mysqli_real_escape_string($connection, $_GET['monthsNum']);
                $query5 = "SELECT sum(total_price) from team35_order
                where date between date_sub(now(), INTERVAL " . $months . " MONTH) and now()";

                $result = mysqli_query($connection, $query5);
                if (!$result) {
                    die("DB query failed.");
                }

                echo '<main class="shift">
                <h1>Results: </h1>
                <h3>Showing income '.$_GET['monthsNum'].' months back:</h3>';
                $row5 = mysqli_fetch_assoc($result);
                echo '<h3>total of: '.$row5["sum(total_price)"].'</h3>';
                echo '</main>';
            }
        }
    } else {
        echo '    <form action="#" method="get" class="questionForm">
        <div class="mb-3">
            <label class="form-label">Enter an action number:</label>
            <input type="text" class="form-control" name="actionNum" value="">
        </div>
        <button type="submit" class="btn btn-primary landing-btn save-account-btn">enter</button>
    </form>';
    }
    ?>
    <div><?php if (isset($message)) { echo $message; } ?></div>
</body>
</html>
<?php
mysqli_free_result($result);
mysqli_close($connection);
?>