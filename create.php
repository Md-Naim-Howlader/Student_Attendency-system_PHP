<?php include "inc/header.php"; ?>

<?php

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $addStudent = $stdManage->addStudent($_POST);
    }

?>

    <main>
        <div class="container">

            <div class="card border bg-light">
                <div class="card-header p-3 d-flex justify-content-between align-items-center">
                    <a class="btn btn-primary" href="index.php">Back</a>
                    <a class="btn btn-success" href="attendence_list.php">View All</a>

                </div>
                <div class="card-body">
                     <div class="bg-light p-3 border rounded text-center">
                        <h3>Create Student</h3>
                    </div>

                    <div>
                        <?php
                            if(isset($addStudent)) {
                                echo $addStudent;
                            }
                        ?>
                    </div>
                    <div class="bg-light border mt-4 p-5">
                        <form class="w-50" action="" method="POST">
                            <div>
                                <label class="form-label h6" for="name">Student Name:</label>
                                <input class="form-control" type="text" name="name" id="name" >
                            </div>
                            <div class="mt-3">
                                <label class="form-label h6" for="roll">Student Roll:</label>
                                <input class="form-control" type="number" name="roll" id="roll" >
                            </div>
                            <div class="mt-3">
                                <input class="btn btn-success" type="submit" name="submit" value="Add Student">
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </main>
   <?php include "inc/footer.php" ?>