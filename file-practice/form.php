<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
     rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    
<div class="container">
   <div class="row justify-content-center mt-5">
    <div class="col-sm-8">
        <h2>Student Registration</h2>
        <form action="qaade.php" method="post">
         <div class="mb-3">
                <label for="id" class="form-label">student id</label>
                <input type="id" name="student_id" class="form-control" id="id" placeholder="Enter student id">
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="student_name" class="form-control" id="name" placeholder="Enter student name">
            </div>
        
            <div class="mb-3">
                <label for="CLASS" class="form-label">Class</label>
                <input type="text" name="student_class" class="form-control" id="CLASS" placeholder="Enter student class">
            </div>
            <button type="submit" class="btn btn-primary" name="insert">save info</button>
            <button type="submit" class="btn btn-success" name="update">update info</button>
        </form>
    </div>
   </div> 
</div>








<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>