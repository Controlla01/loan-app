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
                <a href="<?php echo $websiteUrl ?>/index" title="REQUEST FOR LOAN">Request For Loan</a>
              </li>
            </ul>
          </nav>
        </div>
      </header>



      <div class="details-section request-div">
        <div class="details-section request-div-in">
          <div class="search-box">
            <h2>All Loan Requests</h2>
            <input type="text" placeholder="Search Here... 🔍">
          </div>

          <div class="loan-boxes" id="loanRequestContainer">


            <script>
              _fetchLoanRequest();
            </script>


            <!-- <div class="loan-card" onclick="_actionModal('open')">
              <small>LOAN00220250514035852</small>
              <h3>CONTROLLA</h3>
              <div class="amount-line">₦ 600000.00 <span>6 months</span></div>
            </div> -->

          </div>
        </div>
      </div>
    </div>

    <div class="right-div">
      <img src="<?php echo $websiteUrl ?>/images/house.jpg">
    </div>


    <div class="loan-details-back" id='modal'>
      <div class="loan-details-back-div">

        <div class="loan-details">
          <div class="loan-details-header">
            <h2>Loan Repayment Details</h2>
            <button onclick="_actionModal('close')"> close</button>
          </div>
        </div>

        <div class="loan-table-div">
          <div class="loan-table-scroll">
            <div class="loan-cardd">

              <div class="loan-card-div-in">
                <h4>Loan ID:</h4>
                <span id="loanId">-</span>
              </div>

              <div class="loan-card-div-in">
                <h4>Fullname:</h4>
                <span id="fullName">-</span>
              </div>

              <div class="loan-card-div-in">
                <h4>Amount:</h4>
                <span id="loanAmount">₦0.00</span>
              </div>

              <div class="loan-card-div-in">
                <h4>Total Repayment:</h4>
                <span id="totalrepayment">₦0.00</span>
              </div>

              <div class="loan-card-div-in">
                <h4>Duration:</h4>
                <span id="loanDuration">-</span>
              </div>

              <div class="loan-card-div-in">
                <h4>Date:</h4>
                <span id="createdAt">-</span>
              </div>
            </div>

            <div class="loan-table-div">
              <table>
                <thead>
                  <tr>

                  </tr>
                </thead>
                <tbody id="loanBreakdown"></tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</body>


</html>