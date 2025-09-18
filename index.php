<?php include 'config/config.php'; ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
  <title><?php echo $appName ?></title>
  <?php include 'meta.php'; ?>
  <meta name="keywords" content="ABCC parent portal, Advanced Breed Group Of Schools parent portal, Advanced Breed Group Of Schools portal" />
  <meta name="description" content="Your Child's Education is at Your Fingertips!" />
</head>

<body>
  <?php include 'alert.php'; ?>

  <section class="main-div">
    <div class="left-div">
      <header>
        <div class="main-header">
          <div class="logo-links">
            <img src="<?php echo $websiteUrl ?>/images/logo.png" class="logo">
          </div>

          <nav>
            <ul>
              <li>
                <a href="#" title="REQUEST FOR LOAN">Request For Loan</a>
              </li>
              <li>
                <a href="<?php echo $websiteUrl ?>/loanrequests" title="VIEW LOAN DETAILS">View Loan Details</a>
              </li>
            </ul>
          </nav>
        </div>
      </header>

      <div class="form-section">
        <div class="form-back-section">
          <h2>Request For Loan</h2>


          <div class="text_field_container" id="fullName_container">
            <script>
              textField({
                id: 'fullName',
                title: 'Enter Full Name Here'
              });
            </script>
          </div>

          <div class="text_field_container" id="loanAmount_container">
            <script>
              textField({
                id: 'loanAmount',
                title: 'Enter Loan Amount Here'
              });
            </script>
          </div>

          <div class="text_field_container" id="loanInterest_container">
            <script>
              textField({
                id: 'loanInterest',
                title: 'Enter Loan Interest Here'
              });
            </script>
          </div>

          <div class="text_field_container" id="loanDuration_container">
            <script>
              selectField({
                id: 'loanDuration',
                title: 'Select Duration'
              });
              _getSelectloanDuration('loanDuration');
            </script>
          </div>

          <div class="btns">
            <button class="blue-btn" title="Request for Loan" onclick="_getLoanBtn()">Request for Loan</button>
            <button class="red-btn" title="Clear" onclick="_clearBtn()">Clear</button>
          </div>
        </div>
      </div>
    </div>

    <div class="right-div">
      <div class="right-div-img">
        <img src="<?php echo $websiteUrl ?>/images/house.jpg">
      </div>
    </div>
  </section>

</body>


</html>