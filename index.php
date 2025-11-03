<?php include "inc/header.php"; ?>

<?php
  error_reporting(0);
  if($_SERVER['REQUEST_METHOD'] == "POST") {
    $attend = $_POST['attend'];
    $attend_student = $stdManage->attendStudent($attend);
  }

?>

    <main>
      <div class="container">
        <div >
          <?php
            if(isset($attend_student))
              echo $attend_student;
          ?>
        </div>
        <div class="card border bg-light">
          <div
            class="card-header p-3 d-flex justify-content-between align-items-center"
          >
            <a class="btn btn-primary" href="create.php">Add Student</a>
            <a class="btn btn-success" href="attendence_list.php">View All Attendence</a>
          </div>
          <div class="card-body">
            <div class="bg-light p-3 border rounded text-center">
                <h3>Student Attendence</h3>
              <h4>Date: <?php echo date("d-m-Y");  ?></h4>
            </div>
            <form action="" method="post">
              <table class="table table-striped border bg-light mt-4">
              <thead>
                <tr>
                  <th>Serial no.</th>
                  <th>Student Name</th>
                  <th>Student Roll</th>
                  <th>Attendence</th>
                </tr>
              </thead>
              <tbody>
                <?php
                   $allStudents = $stdManage->getAllStudent();
                  $i = 0;
                  foreach ($allStudents as  $student) {
                    ++$i;
                ?>
                <tr>
                  <td><?php echo $i ?></td>
                  <td><?php echo $student['name'] ?></td>
                  <td><?php echo $student['roll'] ?></td>
                  <td>
                    <input type="radio" name="attend[<?php echo $student['roll'] ?>]" value="present" /> P
                    <input type="radio" name="attend[<?php echo $student['roll'] ?>]" value="absent" /> A
                  </td>
                </tr>
                <?php } ?>

              </tbody>
            </table>
            <input type="submit" value="Submit" class="btn btn-primary">
            </form>
          </div>
        </div>
      </div>
    </main>
<?php include "inc/footer.php"; ?>