<?php
        if (isset($_POST['submit'])) {
            $conn = new mysqli('localhost', 'root', '', '1_indust_tb');

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $start_time = $_POST['start_time'];
            $on_time = $_POST['on_time'];
            $end_time = $_POST['end_time'];
            $temperature = $_POST['temperature'];
            $load_type = $_POST['load_type'];

            $sql = "INSERT INTO time_temperature (start_time, on_time, end_time, temperature, load_type) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssds", $start_time, $on_time, $end_time, $temperature, $load_type);

            if ($stmt->execute()) {
                echo "<p>Record Added successfully!</p>";
            } else {
                echo "<p>Error: " . $stmt->error . "</p>";
            }

            $stmt->close();
            $conn->close();
        }
        ?>