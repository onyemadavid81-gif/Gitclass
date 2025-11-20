<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>

<h1 class="container">REGISTRATION FORM</h1> 
<div class="container">
  <div class="row">
     <div class="col-md-6">
      <div></div>
      <form action="proc-registration.php" method="post">
        <div class="mt-3 mb-5">
        <label for="exampleFormControlInput1" class="form-label"><strong>First Name</strong></label>
        <input type="text" class="form-control" name="fname" id="exampleFormControlInput1" placeholder="Enter Fullname">
      </div>
        <div class="mb-5">
  <label for="exampleFormControlInput1" class="form-label"><strong>Lastname</strong></label>
  <input type="name" class="form-control" name="lname" id="exampleFormControlInput1" placeholder="Enter Lastname">
</div>



<div class="mb-4">
   <label class="form-label"><strong>Gender</strong></label>
   <div class="d-flex gap-5">
      <div class="form-check d-flex gap-2">
          <input class="form-check-input" type="radio" name="gender" id="radioDefaault1" value="male">
          <label class="form-check-label" for="radioDefault1">Male</label>
      </div>
      <div class="form-check d-flex gap-2">
          <input class="form-check-input" type="radio" name="gender" id="radioDefaault2" value="Female">
          <label class="form-check-label" for="radioDefault2">Female</label>
      </div>
   </div>
</div>

<div class="mb-4">
   <label class="form-label"><strong>Date of Birth</strong></label>
   <input type="date" class="form-control" name="dob" placeholder="DD/MM/YYYY">
</div>
  

<div class="mt-5">
    <form>
      <div class="mb-5">
        <label for="state" class="form-label"><strong>State of Origin</strong></label>
        <select class="form-select" id="state" name="state">
          <option value="">Select State</option>
          <option value="abia">Abia</option>
          <option value="adamawa">Adamawa</option>
          <option value="akwa_ibom">Akwa Ibom</option>
          <option value="anambra">Anambra</option>
          <option value="bauchi">Bauchi</option>
          <option value="bayelsa">Bayelsa</option>
          <option value="benue">Benue</option>
          <option value="borno">Borno</option>
          <option value="cross_river">Cross River</option>
          <option value="delta">Delta</option>
          <option value="ebonyi">Ebonyi</option>
          <option value="edo">Edo</option>
          <option value="ekiti">Ekiti</option>
          <option value="enugu">Enugu</option>
          <option value="gombe">Gombe</option>
          <option value="imo">Imo</option>
          <option value="jigawa">Jigawa</option>
          <option value="kaduna">Kaduna</option>
          <option value="kano">Kano</option>
          <option value="katsina">Katsina</option>
          <option value="kebbi">Kebbi</option>
          <option value="kogi">Kogi</option>
          <option value="kwara">Kwara</option>
          <option value="lagos">Lagos</option>
          <option value="nasarawa">Nasarawa</option>
          <option value="niger">Niger</option>
          <option value="ogun">Ogun</option>
          <option value="ondo">Ondo</option>
          <option value="osun">Osun</option>
          <option value="oyo">Oyo</option>
          <option value="plateau">Plateau</option>
          <option value="rivers">Rivers</option>
          <option value="sokoto">Sokoto</option>
          <option value="taraba">Taraba</option>
          <option value="yobe">Yobe</option>
          <option value="zamfara">Zamfara</option>
          <option value="fct">Federal Capital Territory (Abuja)</option>
        </select>
      </div>


    <div class="mb-5"> 
        <label for="qualification" class="form-label"><strong>Qualification</strong></label>
        <select class="form-select" id="qualification" name="qualification">
          <option value="">Select Qualification</option>
          <option value="fsclc">First School Leaving Certificate (FSLC)</option>
          <option value="waec">WAEC / NECO / GCE (O’Level)</option>
          <option value="nd">National Diploma (ND)</option>
          <option value="nce">Nigerian Certificate in Education (NCE)</option>
          <option value="hnc">Higher National Diploma (HND)</option>
          <option value="bsc">Bachelor’s Degree (B.Sc / B.A / B.Ed / B.Eng)</option>
          <option value="pgd">Postgraduate Diploma (PGD)</option>
          <option value="msc">Master’s Degree (M.Sc / M.A / M.Ed / M.Eng)</option>
          <option value="phd">Doctorate (Ph.D)</option>
          <option value="prof_cert">Professional Certification (e.g., ICAN, CIPM, COREN)</option>
          <option value="others">Other (Specify)</option>
        </select>
      </div>


      <div class="mb-5">
        <label for="degreeClass" class="form-label"><strong>Class of Degree</strong></label>
        <select class="form-select" id="degreeClass" name="degreeClass">
          <option value="">Select Class of Degree</option>
          <option value="first_class">First Class Honours</option>
          <option value="second_class_upper">Second Class Honours (Upper Division)</option>
          <option value="second_class_lower">Second Class Honours (Lower Division)</option>
          <option value="third_class">Third Class Honours</option>
          <option value="pass">Pass</option>
          <option value="others">Other / Not Applicable</option>
        </select>
      </div>


   
      



      <div class="form-check mb-5">
        <input 
          class="form-check-input" 
          type="checkbox" 
          value="agree" 
          id="termsCheck" 
        >
        <label class="form-check-label" for="termsCheck">
          I agree to the <a href="#" target="_blank">Terms and Conditions</a>.
        </label>
        <div class="invalid-feedback">
          You must agree before submitting.
        </div>
      </div>

 
<button class="btn bg-black text-white" style="width: 100%;">Submit</button>

      </form>
             </div>
  </div>
</div>
 

</body>
</html>
