<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Growtwopro – HAPPE 2025 Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ URL::asset('assets/registeration/registeration.css') }}">
</head>
<body>
  <div class="container">
    <img src="{{ URL::asset('assets/registeration/images/happy_cover_copy.jpg') }}" alt="Growtwopro Banner" class="cover-img" />
    <h1>Growtwopro – HAPPE 2025 Registration</h1>

    <form id="registrationForm" method="POST" enctype="multipart/form-data" novalidate>

      <!-- Email -->
      <div class="mb-3">
        <label class="form-label">Email Address *</label>
        <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
        <div class="invalid-feedback">Please enter a valid email address.</div>
      </div>

      <!-- Full Name -->
      <div class="mb-3">
        <label class="form-label">Full Name (as it should appear on certificate) *</label>
        <input type="text" name="full_name" class="form-control" placeholder="Your full name" required>
        <div class="invalid-feedback">Please enter your full name.</div>
      </div>

      <!-- Governorate -->
      <div class="mb-3">
        <label class="form-label">Governorate *</label>
        <select class="form-select" name="governorate" required>
          <option value="">-- Select Governorate --</option>
          <option value="cairo">Cairo</option>
          <option value="giza">Giza</option>
          <option value="alexandria">Alexandria</option>
          <option value="port_said">Port Said</option>
          <option value="others">Other</option>
        </select>
        <div class="invalid-feedback">Please select your governorate.</div>
      </div>

      <!-- Mobile -->
      <div class="mb-3">
        <label class="form-label">Mobile Number (WhatsApp) *</label>
        <input type="tel" name="mobile" class="form-control" placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" required>
        <div class="invalid-feedback">Please enter a valid Egyptian phone number.</div>
      </div>

      <!-- Position -->
      <div class="mb-3">
        <label class="form-label">Your Position/Title *</label>
        <input type="text" name="position" class="form-control" placeholder="e.g. Marketing Specialist" required>
        <div class="invalid-feedback">Please enter your current position/title.</div>
      </div>

      <!-- Company -->
      <div class="mb-3">
        <label class="form-label">Company Name *</label>
        <input type="text" name="company" class="form-control" placeholder="Company name" required>
        <div class="invalid-feedback">Please enter your company name.</div>
      </div>

      <!-- Experience -->
      <div class="mb-3">
        <label class="form-label">Total Years Of Experience *</label>
        <input type="number" name="experience_years" class="form-control" placeholder="e.g. 3" min="0" required>
        <div class="invalid-feedback">Please enter your total years of experience.</div>
      </div>

      <!-- Subscription -->
      <div class="mb-3 form-check-group" id="subscriptionGroup">
        <label class="form-label d-block">Subscription Type? *</label>

        <div class="form-check">
          <input class="form-check-input" type="radio" id="sub1" name="subscription" value="daypass">
          <label class="form-check-label" for="sub1">Day Pass – One day without break (749 EGP)</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="radio" id="sub2" name="subscription" value="full">
          <label class="form-check-label" for="sub2">Full Event Pass – Two days without break (1199 EGP)</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="radio" id="sub3" name="subscription" value="premium">
          <label class="form-check-label" for="sub3">Premium Pass – Two days with break & book (1499 EGP)</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="radio" id="sub4" name="subscription" value="elite">
          <label class="form-check-label" for="sub4">Elite Pass – Two days with break & book & one mock (1699 EGP)</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="radio" id="sub5" name="subscription" value="mock">
          <label class="form-check-label" for="sub5">Mock Assessment – 600 EGP per workshop</label>
        </div>

        <div class="invalid-feedback">Please select a subscription type.</div>
      </div>

      <!-- Items -->
      <div class="mb-3 form-check-group" id="itemsGroup">
        <label class="form-label d-block">According to your subscription, please choose the ACTUAL items *</label>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it1" name="items[]" value="day1">
          <label class="form-check-label" for="it1">Attend Day 1 – November 7</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it2" name="items[]" value="day2">
          <label class="form-check-label" for="it2">Attend Day 2 – November 8</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it3" name="items[]" value="break1">
          <label class="form-check-label" for="it3">Break – Day 1</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it4" name="items[]" value="break2">
          <label class="form-check-label" for="it4">Break – Day 2</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it5" name="items[]" value="book">
          <label class="form-check-label" for="it5">Grow Pro Book</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it6" name="items[]" value="mock1">
          <label class="form-check-label" for="it6">Mock Assessment – District Manager Case (7 Nov.)</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it7" name="items[]" value="mock2">
          <label class="form-check-label" for="it7">Mock Assessment – Product Manager Case (8 Nov.)</label>
        </div>

        <div class="invalid-feedback">Please choose at least one item.</div>
      </div>

      <!-- Payment Screenshot -->
      <div class="mb-3">
        <label class="form-label">Upload your payment screenshot *</label>
        <input type="file" name="payment_screenshot" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
        <div class="invalid-feedback">Please upload your payment screenshot.</div>
      </div>

      <!-- Comment -->
      <div class="mb-3">
        <label class="form-label">Any comment? *</label>
        <textarea name="comment" class="form-control" rows="3" placeholder="Write any comment or note..." required></textarea>
        <div class="invalid-feedback">Please add a comment or write N/A.</div>
      </div>

      <button type="submit" class="btn btn-primary w-100">Submit Registration</button>
    </form>
  </div>

  <script>
    document.getElementById('registrationForm').addEventListener('submit', function (event) {
      event.preventDefault();
      const form = event.target;
      form.classList.add('was-validated');
      let valid = true;

      // Subscription validation
      const subscriptionGroup = document.getElementById('subscriptionGroup');
      const subscriptionSelected = form.querySelector('input[name="subscription"]:checked');
      if (!subscriptionSelected) {
        subscriptionGroup.classList.add('invalid');
        valid = false;
      } else subscriptionGroup.classList.remove('invalid');

      // Items validation
      const itemsGroup = document.getElementById('itemsGroup');
      const itemsSelected = form.querySelectorAll('input[name="items[]"]:checked');
      if (itemsSelected.length === 0) {
        itemsGroup.classList.add('invalid');
        valid = false;
      } else itemsGroup.classList.remove('invalid');

      // File size validation (10MB)
      const fileInput = form.querySelector('input[name="payment_screenshot"]');
      if (fileInput.files.length > 0 && fileInput.files[0].size > 10 * 1024 * 1024) {
        alert('File size exceeds 10 MB. Please upload a smaller file.');
        valid = false;
      }

      if (valid && form.checkValidity()) {
        alert('Form submitted successfully!');
        form.reset();
        form.classList.remove('was-validated');
      }
    });
  </script>
</body>
</html>
