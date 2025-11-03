<?php include "inc/header.php"; ?>


    <main>
      <div class="container">

        <div class="card border bg-light">
          <div
            class="card-header p-3 d-flex justify-content-between align-items-center"
          >
            <button class="btn btn-primary" onclick="window.history.back()">Go Back</button>
            <a class="btn btn-success" href="index.php">Take Attendence</a>
          </div>
          <div class="card-body">
            <div class="bg-light p-3 border rounded text-center">
                   <h3>Attendence Lists</h3>

            </div>

              <table class="table table-striped border bg-light mt-4">
              <thead>
                <tr>
                  <th>Serial no.</th>
                  <th>Attendence Date</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                   $dateLists = $stdManage->getDateLists();
                  $i = 0;
                  foreach ($dateLists as  $date) {
                    ++$i;
                ?>
                <tr>
                  <td><?php echo $i ?></td>
                  <td><?php echo $date['att_time'] ?></td>
                  <td>
                    <a class="btn btn-primary" href="date_view.php?dt=<?php echo $date['att_time'] ?>">View</a>
                  </td>

                </tr>
                <?php } ?>

              </tbody>
            </table>

          </div>
        </div>
      </div>
    </main>
<?php include "inc/footer.php"; ?>