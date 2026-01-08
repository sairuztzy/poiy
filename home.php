<?php include('db_connect.php') ?>
<!-- Info boxes -->
<?php if($_SESSION['login_type'] == 1): ?>
        <div class="row">
          <div class="col-12 col-sm-6 col-md-4">
            <div class="info-box d-flex flex-column">
              <!-- <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span> -->
              <img src="./assets/dist/img/svg/student.svg" class="db-img-student"/>
              <div class="info-box-content bg-custom-green rounded mt-3">
                <span class="info-box-text text-white text-lg">Total Students</span>
                <span class="info-box-number text-white text-lg">
                  <?php echo $conn->query("SELECT * FROM students")->num_rows; ?>
                </span>
              </div>
            </div>
          </div>
           <div class="col-12 col-sm-6 col-md-4">
            <div class="info-box d-flex flex-column">
              <!-- <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-th-list"></i></span> -->
              <img src="./assets/dist/img/svg/class.svg" class="db-img-class"/>
              <div class="info-box-content bg-custom-green rounded rounded mt-3">
                <span class="info-box-text text-white text-lg">Total Classes</span>
                <span class="info-box-number text-white text-lg">
                  <?php echo $conn->query("SELECT * FROM classes")->num_rows; ?>
                </span>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-4">
            <div class="info-box d-flex flex-column">
              <!-- <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-book"></i></span> -->
              <img src="./assets/dist/img/svg/book.svg" class="db-img-book"/>
              <div class="info-box-content bg-custom-green rounded mt-3">
                <span class="info-box-text text-white text-lg">Total Subject</span>
                <span class="info-box-number text-white text-lg">
                  <?php echo $conn->query("SELECT * FROM subjects")->num_rows; ?>
                </span>
              </div>
            </div>
          </div>
      </div>

<?php else: ?>
	 <div class="col-12">
          <div class="card">
          	<div class="card-body">
          		Welcome <?php echo $_SESSION['login_name'] ?>!
          	</div>
          </div>
      </div>
          
<?php endif; ?>
