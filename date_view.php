<?php include "inc/header.php"; ?>

<?php
  error_reporting(0);
   if(isset($_GET['dt'])) {
    $dt = $_GET['dt'];

  }
  if($_SERVER['REQUEST_METHOD'] == "POST") {
    $attend = $_POST['attend'];
    $attend_student = $stdManage->updateAttendStudent($attend, $dt);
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
            <button class="btn btn-primary" onclick="window.history.back()">Go Back</button>
          </div>
          <div class="card-body">
            <div class="bg-light p-3 border rounded text-center">
              <h3>Attendence Date View</h3>
              <h4>Attendence Date: <?php echo date("d-m-Y", strtotime($dt));  ?></h4>
            </div>
            <form action="" method="post">
              <table class="table table-striped border bg-light mt-4">
              <thead>
                <tr>
                  <th>Serial no.</th>
                  <th>Attendence Date</th>
                  <th>Student Name</th>
                  <th>Student Roll</th>
                  <th>Attendence</th>
                </tr>
              </thead>
              <tbody>
                <?php
                   $allStudents = $stdManage->getStudentByDate($dt);
                  $i = 0;
                  foreach ($allStudents as  $student) {
                    ++$i;
                ?>
                <tr>
                  <td><?php echo $i ?></td>
                  <td><?php echo date("d-m-Y", strtotime( $student['att_time'])) ?></td>
                  <td><?php echo $student['name'] ?></td>
                  <td><?php echo $student['roll'] ?></td>
                  <td>
                    <input <?php if($student['attend'] == "present") {echo "checked";}?>  type="radio" name="attend[<?php echo $student['roll'] ?>]" value="present" /> P

                    <input <?php if($student['attend'] == "absent") {echo "checked";}?> type="radio" name="attend[<?php echo $student['roll'] ?>]" value="absent" /> A
                  </td>
                </tr>
                <?php } ?>

              </tbody>
            </table>
            <div class="text-end">
            <input type="submit" value="Update" class="btn btn-primary">
            </div>
            </form>
          </div>
        </div>
      </div>
    </main>
<?php include "inc/footer.php"; ?>