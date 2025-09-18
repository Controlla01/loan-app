function _actionModal(action) {
  if (action === 'open') {
    $('#modal').css('display', 'flex');
  } else {
    $('#modal').css('display', 'none');
  }
}



function _clearBtn() {
  $('#fullName, #loanAmount, #loanInterest, #loanDuration').val('');
  $('.text_field_container').removeClass('issue');
  $('.text_field_container small').remove();
}



function _getLoanBtn() {
  const fullName = $('#fullName').val().trim();
  const loanAmount = $('#loanAmount').val().trim();
  const loanInterest = $('#loanInterest').val().trim();
  const loanDuration = $('#loanDuration').val().trim();

  // Reset all previous error states
  $('.text_field_container').removeClass('issue');
  $('.text_field_container small').remove();

  let hasError = false;

  // FULL NAME
  if (!fullName) {
    $('#fullName_container').addClass('issue');
    $('#fullName_container').append('<small class="error">USER ERROR! Kindly provide full name to continue</small>');
    hasError = true;
  } else if (!/^[A-Za-z\s]+$/.test(fullName)) {
    $('#fullName_container').addClass('issue');
    $('#fullName_container').append('<small class="error">USER ERROR! Full name must not contain numbers or special characters</small>');
    hasError = true;
  }

  // LOAN AMOUNT
  if (!loanAmount) {
    $('#loanAmount_container').addClass('issue');
    $('#loanAmount_container').append('<small class="error">USER ERROR! Kindly provide loan amount to continue</small>');
    hasError = true;
  } else if (isNaN(loanAmount) || Number(loanAmount) <= 0) {
    $('#loanAmount_container').addClass('issue');
    $('#loanAmount_container').append('<small class="error">USER ERROR! Loan amount must be a number greater than zero</small>');
    hasError = true;
  }

  // LOAN INTEREST
  if (!loanInterest) {
    $('#loanInterest_container').addClass('issue');
    $('#loanInterest_container').append('<small class="error">USER ERROR! Kindly provide loan interest to continue</small>');
    hasError = true;
  } else if (isNaN(loanInterest) || Number(loanInterest) < 0) {
    $('#loanInterest_container').addClass('issue');
    $('#loanInterest_container').append('<small class="error">USER ERROR! Interest must be a valid non-negative number</small>');
    hasError = true;
  }

  // LOAN DURATION
  if (!loanDuration) {
    $('#loanDuration_container').addClass('issue');
    $('#loanDuration_container').append('<small class="error">USER ERROR! Kindly select a loan duration to continue</small>');
    hasError = true;
  }

  if (hasError) return;

  // Submit logic here
  const formData = new FormData();
  formData.append("fullName", fullName);
  formData.append("loanAmount", loanAmount);
  formData.append("loanInterest", loanInterest);
  formData.append("loanDuration", loanDuration);

  $.ajax({
    type: "POST",
    url: endPoint + '/loan/loan-request',
    data: formData,
    contentType: false,
    processData: false,
    dataType: "json",
    headers: { 'apiKey': apiKey },
    success: function (info) {
      if (info.success) {
        _actionAlert(info.message, true);
        _clearBtn();
      } else {
        _actionAlert(info.message, false);
      }
    },
    error: function () {
      _actionAlert('An error occurred while processing your request.', false);
    }
  });
}



function _fetchLoanRequest() {
  $.ajax({
    type: "GET",
    url: endPoint + '/loan/fetch-loan-requests',
    dataType: "json",
    headers: {
      'apiKey': apiKey
    },

    success: function (info) {
      const fetch = info.data;
      let text = '';

      if (info.success) {
        for (let i = 0; i < fetch.length; i++) {
          const loanId = fetch[i].loanId;
          const fullName = fetch[i].fullName;
          const loanAmount = fetch[i].loanAmount;
          const loanDuration = fetch[i].loanDuration;

          text += `
            <div class="loan-card" onclick="fetchLoanBreakdown('${loanId}')">
              <small>${loanId}</small>
              <h3>${fullName}</h3>
              <div class="amount-line">₦${Number(loanAmount).toLocaleString()}.00 <span>${loanDuration} months</span></div>
            </div>
          `;
        }

        $('#loanRequestContainer').html(text);
      } else {
        _actionAlert(info.message || "Failed to fetch loan requests", false);
      }
    },

    error: function () {
      _actionAlert('Network error! Unable to load loan request data.', false);
    }
  });
}


function fetchLoanBreakdown(loanId) {
  $.ajax({
    type: "GET",
    url: `${endPoint}/loan/fetch-loan-breakdown?loanId=${loanId}`,
    dataType: "json",
    headers: { 'apiKey': apiKey },

    success: function (info) {
      const fetch = info.data;
      const success = info.success;
      const message = info.message;

      const loanId = info.loanId;
      const fullName = info.fullName;
      const loanAmount = info.loanAmount;
      const loanDuration = info.loanDuration;
      const totalrepayment = info.totalrepayment;
      const date = info.date;


      $('#loanId').html(loanId);
      $('#fullName').html(fullName);
      $('#loanAmount').html(`₦ ${loanAmount}`);
      $('#loanDuration').html(`${loanDuration} months`);
      $('#totalrepayment').html(`₦ ${totalrepayment}`);
      $('#createdAt').html(date);

      let text = '';

      if (success === true) {

        text += `
          <tr>
            <th>MONTH(S)</th>
            <th>LOAN BALANCE</th>
            <th>SUB PAYMENT</th>
            <th>INTEREST</th>
            <th>TOTAL REPAYMENT</th>
          </tr>
          `;


        for (let i = 0; i < fetch.length; i++) {
          const month = fetch[i].month;
          const subPayment = fetch[i].subPayment;
          const interestAmount = fetch[i].interestAmount;
          const totalMonthlyRepayment = fetch[i].totalMonthlyRepayment;
          const loanBalance = fetch[i].loanBalance;

          text += `
            <tr>
              <td>${month}</td>
              <td>₦ ${subPayment}</td>
              <td>₦ ${interestAmount}</td>
              <td>₦ ${totalMonthlyRepayment}</td>
              <td>₦ ${loanBalance}</td>
            </tr>`;
        }
        $('#loanBreakdown').html(text);
        _actionModal('open');
      } else {
        _actionAlert(message, false);
        $('#loanBreakdown').html('');
      }
    },

    error: function () {
      _actionAlert('An error occurred while processing your request! Please try again.', false);
    }
  });
}












// $('#modal').css('display',action==='open' ? 'flex' :'none');

// function _closeModal(){
//     $('#modal').css('display', 'none');
// }

// function _openModal(){
//     $('#modal').css('display', 'flex');
// }