// jQuery validation: runs when the user clicks Register
$(document).ready(function () {

  $('#regForm').on('submit', function (e) {
    var ok = true;
    $('.err').text('');           // clear old messages
    $('.bad').removeClass('bad'); // clear red borders

    // small helper: show an error message under a field
    function fail(id, msg) {
      $('#e-' + id).text(msg);
      $('#' + id).addClass('bad');
      ok = false;
    }

    var name = $.trim($('#name').val());
    if (name.length < 3) fail('name', 'Enter your full name (at least 3 letters).');

    var email = $.trim($('#email').val());
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) fail('email', 'Enter a valid email like name@gmail.com');

    if (!/^[6-9][0-9]{9}$/.test($('#phone').val())) fail('phone', 'Enter a 10-digit mobile number.');

    if ($('#dob').val() === '') fail('dob', 'Choose your date of birth.');

    if (!$('input[name=gender]:checked').length) fail('gender', 'Select your gender.');

    if ($.trim($('#college').val()) === '') fail('college', 'Enter your college name.');

    if ($('#year').val() === '') fail('year', 'Select your year of study.');

    if (!$('input[name="topics[]"]:checked').length) fail('topics', 'Select at least one topic.');

    if ($.trim($('#address').val()).length < 5) fail('address', 'Enter your address.');

    if (!$('#agree').is(':checked')) fail('agree', 'Please tick the confirmation box.');

    // if anything is wrong, stop the form from going to PHP
    if (!ok) e.preventDefault();
  });
});
