<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include './inc/db.php';
include './inc/from.php';
include './inc/select.php';
include './inc/dp_close.php';

?>

<?php include_once './parts/header.php'; ?>
   


    <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
     <div class="col-md-5 p-lg-5 mx-auto my-5">
      <img src="../win/WhatsApp Image 2025-08-08 at 7.51.18 PM (4).jpeg" alt="">
      <h1 class="display-4 fw-normal">اربح مع عبدالرحمن</h1>
      <p class="lead fw-normal">باقى على فتح التسجيل</p>
      <h5 id="count-down"></h5>
      <p class="lead fw-normal">للسحب على ربح نسخه مجانيه من برنامج</p>
    
     </div>

     <div class="container">
      <h3>للدخول فى السحب اتبع ما يلى:</h3>
      <ul class="list-group list-group-flush">
      <li class="list-group-item">تابع البث الماشر على صفحتى على فيسبوك بالتاريخ المذكور اعلاه</li>
      <li class="list-group-item">ساقوم ببث مباشر لمده ساعه عبارة عن اسئله و اجوبه حرة للجميع</li>
      <li class="list-group-item">خلال فتره الساعه سيتم فتح صفحه التسجيل عنا حيث ستقوم بتسجيل اسمك و ايميلك</li>
      <li class="list-group-item">بنهايه البث سيتم اختيار اسم واحد من قاعده البيانات بشكل عشوائى</li>
      <li class="list-group-item">الرابح سيحصل على نسخه مجانيه من برنامج كامتازيا</li>
    </ul>
     </div>
    </div>  


    
         <div class="container">

    <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center ">
     <div class="col-md-5 p-lg-5 mx-auto my-5">
      <form action="index.php" <?php $_SERVER['PHP_SELF'] ?> method="POST">
        <h3>الرجاء ادخل معلوماتك</h3>
  <div class="mb-3">
    <label for="fristName" class="form-label">الاسم الاول</label>
    <input type="text" name="fristName" class="form-control" id="fristName" value="<?php echo $fristName; ?>" >
    <div  class="form-text error"><?php echo $errors['fristNameError']; ?></div>
  </div>

     <div class="mb-3">
    <label for="lastName" class="form-label">الاسم الاخير</label>
    <input type="text" name="lastName" class="form-control" id="lastName" value="<?php echo $lastName; ?>" >
    <div  class="form-text error"><?php echo $errors['LastNameError']; ?></div>
  </div>

     <div class="mb-3">
    <label for="email" class="form-label">البريد الالكترونى</label>
    <input type="text" name="email" class="form-control" id="email" value="<?php echo $email; ?>" >
    <div  class="form-text error"><?php echo $errors['EmailError']; ?></div>
  </div>
  
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
    </div>
        <!--
    <form action="index.php" method="POST">
        <input type="text" name="fristName" placeholder="First Name">
        <input type="text" name="lastName"  placeholder="Last Name">
        <input type="text" name="email"     placeholder="Email">
        <input type="submit" name="submit" value="Send">
    </form> 


    <?php foreach($users as $user): ?>
        <h1><?php echo htmlspecialchars($user['fristName']) . ' ' . htmlspecialchars($user['lastName']) . ' <br> ' . htmlspecialchars($user['email']); ?></h1>
    <?php endforeach; ?>
    -->



   


   <!-- Button trigger modal -->
    <div class="d-grid gap-2 col-6 mx-auto my-5">
<button type="button" id="winner" class="btn btn-primary" >
  اختيار الرابح
</button>
</div>
<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modal" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        
           <h5 class="modal-title" id="modal">الرابح فى المسابقه</h5>
        
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php foreach($users as $user): ?>
           <h1 class="display-3 text-center modal-title" id="modal"><?php echo htmlspecialchars($user['fristName']) . ' ' . htmlspecialchars($user['lastName']); ?></h1>
        <?php endforeach; ?>
      </div>
     
    </div>
  </div>
</div>

   

<?php include_once './parts/footer.php'; ?>