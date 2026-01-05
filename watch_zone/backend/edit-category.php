<?php include'partials/header.php' ?>

<?php

$showAlert = false;
$showError = false;
$exists = false;

$con = new mysqli("localhost", "root", "", "watch_zone");
// Check connection
if ($con->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST["name"];
    $description = $_POST["description"];
           
            $sql = "UPDATE `product_categories` SET  `name`='$name', `description`='$description', `updated_at`=current_timestamp() where id = ".$id ;
            $result = mysqli_query($con, $sql); 
            header('location:categories.php');
            // if ($result) {
            //     $showAlert = true;
                 
            // }

} //end if   




if ($showAlert) {

    echo ' <div class="alert alert-success 
            alert-dismissible fade show" role="alert">
    
            <strong>Success!</strong> Category is updated successfully. 
            <button type="button" class="close"
                data-dismiss="alert" aria-label="Close"> 
                <span aria-hidden="true">×</span> 
            </button> 
        </div> ';
}

if ($showError) {

    echo ' <div class="alert alert-danger 
            alert-dismissible fade show" role="alert"> 
        <strong>Error!</strong> ' . $showError . '
    
       <button type="button" class="close" 
            data-dismiss="alert aria-label="Close">
            <span aria-hidden="true">×</span> 
       </button> 
     </div> ';
}

if ($exists) {
    echo ' <div class="alert alert-danger 
            alert-dismissible fade show" role="alert">
    
        <strong>Error!</strong>' . $exists . '
        <button type="button" class="close" 
            data-dismiss="alert" aria-label="Close"> 
            <span aria-hidden="true">×</span> 
        </button>
       </div>';
}

?> 

<section class="vh-100" style="background-color: #eee;">
    <div class="container h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-lg-12 col-xl-11">
                <div class="card text-black" style="border-radius: 25px;">
                    <div class="card-body p-md-5">
                        <div class="row justify-content-center">
                            <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

                                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Update Category </p>

                                <form class="mx-1 mx-md-4" action="edit-category.php" method="POST">
                                    <input type="hidden" name="id" value="<?php if($_GET['id']){echo $_GET['id'];} ?>" />
                                    <div class="d-flex flex-row align-items-center mb-4">
                                        <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                                        <div class="form-outline flex-fill mb-0">
                                            <input type="text" id="name" name="name" class="form-control" required />
                                            <label class="form-label" for="name">Name</label>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-row align-items-center mb-4">
                                        <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                                        <div class="form-outline flex-fill mb-0">
                                            <input type="text" id="description" name="description" class="form-control" required />
                                            <label class="form-label" for="description">Description</label>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">

                                        <button type="submit" class="btn btn-outline-danger">Update Category
                                        </button>
                                    </div>

                                </form>


                            </div>
                            <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center justify-content-center order-1 order-lg-2">

                                <img src="http://source.unsplash.com/360x500/?watch,Women,casual" class="img-fluid opacity-75 rounded" alt="Sample image">

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</section>


<?php include'partials/footer.php' ?>