<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Growtwopro – HAPPE 2025 Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ URL::asset('assets/registeration/registeration.css') }}">
</head>
<body>
  <div class="container">
    <img src="{{ URL::asset('assets/registeration/images/happy_cover_copy.jpg') }}" alt="Growtwopro Banner" class="cover-img" />
    <h1>Growtwopro – HAPPE 2025 Registration</h1>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <form id="registrationForm" method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data" novalidate>
      @csrf

      <!-- Email -->
      <div class="mb-3">
        <label class="form-label">Email Address *</label>
        <input type="email" name="email" class="form-control" placeholder="example@email.com" value="{{ old('email') }}" required>
        <div class="invalid-feedback">Please enter a valid email address.</div>
      </div>

      <!-- Full Name -->
      <div class="mb-3">
        <label class="form-label">Full Name *</label>
        <input type="text" name="full_name" class="form-control" placeholder="Your full name" value="{{ old('full_name') }}" required>
        <div class="invalid-feedback">Please enter your full name.</div>
      </div>

      <!-- Phone -->
      <div class="mb-3">
        <label class="form-label">Phone Number *</label>
        <input type="tel" name="phone" class="form-control" placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" value="{{ old('phone') }}" required>
        <div class="invalid-feedback">Please enter a valid Egyptian phone number.</div>
      </div>

      <!-- University -->
      <div class="mb-3">
        <label class="form-label">University *</label>
        <input type="text" name="university" class="form-control" placeholder="University name" value="{{ old('university') }}" required>
        <div class="invalid-feedback">Please enter your university name.</div>
      </div>

      <!-- Major -->
      <div class="mb-3">
        <label class="form-label">Faculty / Major *</label>
        <input type="text" name="major" class="form-control" placeholder="Faculty or Major" value="{{ old('major') }}" required>
        <div class="invalid-feedback">Please enter your faculty or major.</div>
      </div>

      <!-- Academic Year -->
      <div class="mb-3">
        <label class="form-label">Academic Year *</label>
        <select class="form-select" name="academic_year" required>
          <option value="">-- Select Year --</option>
          <option value="freshman" {{ old('academic_year') == 'freshman' ? 'selected' : '' }}>Freshman</option>
          <option value="sophomore" {{ old('academic_year') == 'sophomore' ? 'selected' : '' }}>Sophomore</option>
          <option value="junior" {{ old('academic_year') == 'junior' ? 'selected' : '' }}>Junior</option>
          <option value="senior" {{ old('academic_year') == 'senior' ? 'selected' : '' }}>Senior</option>
          <option value="graduate" {{ old('academic_year') == 'graduate' ? 'selected' : '' }}>Graduate</option>
        </select>
        <div class="invalid-feedback">Please select your academic year.</div>
      </div>

      <!-- Governorate -->
      <div class="mb-3">
        <label class="form-label">Governorate *</label>
        <select class="form-select" name="governorate" required>
          <option value="">-- Select Governorate --</option>
          <option value="cairo" {{ old('governorate') == 'cairo' ? 'selected' : '' }}>Cairo</option>
          <option value="giza" {{ old('governorate') == 'giza' ? 'selected' : '' }}>Giza</option>
          <option value="alexandria" {{ old('governorate') == 'alexandria' ? 'selected' : '' }}>Alexandria</option>
          <option value="port_said" {{ old('governorate') == 'port_said' ? 'selected' : '' }}>Port Said</option>
          <option value="suez" {{ old('governorate') == 'suez' ? 'selected' : '' }}>Suez</option>
          <option value="ismailia" {{ old('governorate') == 'ismailia' ? 'selected' : '' }}>Ismailia</option>
          <option value="damietta" {{ old('governorate') == 'damietta' ? 'selected' : '' }}>Damietta</option>
          <option value="dakahlia" {{ old('governorate') == 'dakahlia' ? 'selected' : '' }}>Dakahlia</option>
          <option value="sharqia" {{ old('governorate') == 'sharqia' ? 'selected' : '' }}>Sharqia</option>
          <option value="qalyubia" {{ old('governorate') == 'qalyubia' ? 'selected' : '' }}>Qalyubia</option>
          <option value="kafr_el_sheikh" {{ old('governorate') == 'kafr_el_sheikh' ? 'selected' : '' }}>Kafr El Sheikh</option>
          <option value="gharbia" {{ old('governorate') == 'gharbia' ? 'selected' : '' }}>Gharbia</option>
          <option value="monufia" {{ old('governorate') == 'monufia' ? 'selected' : '' }}>Monufia</option>
          <option value="beheira" {{ old('governorate') == 'beheira' ? 'selected' : '' }}>Beheira</option>
          <option value="fayoum" {{ old('governorate') == 'fayoum' ? 'selected' : '' }}>Fayoum</option>
          <option value="beni_suef" {{ old('governorate') == 'beni_suef' ? 'selected' : '' }}>Beni Suef</option>
          <option value="minya" {{ old('governorate') == 'minya' ? 'selected' : '' }}>Minya</option>
          <option value="asyut" {{ old('governorate') == 'asyut' ? 'selected' : '' }}>Asyut</option>
          <option value="sohag" {{ old('governorate') == 'sohag' ? 'selected' : '' }}>Sohag</option>
          <option value="qena" {{ old('governorate') == 'qena' ? 'selected' : '' }}>Qena</option>
          <option value="luxor" {{ old('governorate') == 'luxor' ? 'selected' : '' }}>Luxor</option>
          <option value="aswan" {{ old('governorate') == 'aswan' ? 'selected' : '' }}>Aswan</option>
          <option value="red_sea" {{ old('governorate') == 'red_sea' ? 'selected' : '' }}>Red Sea</option>
          <option value="new_valley" {{ old('governorate') == 'new_valley' ? 'selected' : '' }}>New Valley</option>
          <option value="matrouh" {{ old('governorate') == 'matrouh' ? 'selected' : '' }}>Matrouh</option>
          <option value="north_sinai" {{ old('governorate') == 'north_sinai' ? 'selected' : '' }}>North Sinai</option>
          <option value="south_sinai" {{ old('governorate') == 'south_sinai' ? 'selected' : '' }}>South Sinai</option>
        </select>
        <div class="invalid-feedback">Please select your governorate.</div>
      </div>

      <!-- Subscription Type -->
      <div class="mb-3 form-check-group" id="subscriptionGroup">
        <label class="form-label d-block">Subscription Type *</label>
        <div class="form-check">
          <input class="form-check-input" type="radio" id="sub1" name="subscription" value="daypass" {{ old('subscription') == 'daypass' ? 'checked' : '' }}>
          <label class="form-check-label" for="sub1">Day Pass – One day without break (749 EGP)</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" id="sub2" name="subscription" value="full" {{ old('subscription') == 'full' ? 'checked' : '' }}>
          <label class="form-check-label" for="sub2">Full Event Pass – Two days without break (1199 EGP)</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" id="sub3" name="subscription" value="premium" {{ old('subscription') == 'premium' ? 'checked' : '' }}>
          <label class="form-check-label" for="sub3">Premium Pass – Two days with break & book (1499 EGP)</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" id="sub4" name="subscription" value="elite" {{ old('subscription') == 'elite' ? 'checked' : '' }}>
          <label class="form-check-label" for="sub4">Elite Pass – Two days with break & book & one mock (1699 EGP)</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" id="sub5" name="subscription" value="mock" {{ old('subscription') == 'mock' ? 'checked' : '' }}>
          <label class="form-check-label" for="sub5">Mock Assessment – 600 EGP per workshop</label>
        </div>
        <div class="invalid-feedback">Please select a subscription type.</div>
      </div>

      <!-- Items -->
      <div class="mb-3 form-check-group" id="itemsGroup">
        <label class="form-label d-block">According to your subscription, please choose the ACTUAL items *</label>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it1" name="items[]" value="day1" {{ is_array(old('items')) && in_array('day1', old('items')) ? 'checked' : '' }}>
          <label class="form-check-label" for="it1">Attend Day 1 – November 7</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it2" name="items[]" value="day2" {{ is_array(old('items')) && in_array('day2', old('items')) ? 'checked' : '' }}>
          <label class="form-check-label" for="it2">Attend Day 2 – November 8</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it3" name="items[]" value="break1" {{ is_array(old('items')) && in_array('break1', old('items')) ? 'checked' : '' }}>
          <label class="form-check-label" for="it3">Break – Day 1</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it4" name="items[]" value="break2" {{ is_array(old('items')) && in_array('break2', old('items')) ? 'checked' : '' }}>
          <label class="form-check-label" for="it4">Break – Day 2</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it5" name="items[]" value="book" {{ is_array(old('items')) && in_array('book', old('items')) ? 'checked' : '' }}>
          <label class="form-check-label" for="it5">Grow Pro Book</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it6" name="items[]" value="mock1" {{ is_array(old('items')) && in_array('mock1', old('items')) ? 'checked' : '' }}>
          <label class="form-check-label" for="it6">Mock Assessment – District Manager Case (7 Nov.)</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="it7" name="items[]" value="mock2" {{ is_array(old('items')) && in_array('mock2', old('items')) ? 'checked' : '' }}>
          <label class="form-check-label" for="it7">Mock Assessment – Product Manager Case (8 Nov.)</label>
        </div>
        <div class="invalid-feedback">Please choose at least one item.</div>
      </div>

      <!-- Payment Screenshot -->
      <div class="mb-3">
        <label class="form-label">Upload your payment screenshot *</label>
        <input type="file" name="payment_screenshot" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
        <div class="form-text">يمكنك تحميل ملف واحد متوافق. الحد الأقصى لحجم الملف: 10 MB</div>
        <div class="invalid-feedback">Please upload your payment screenshot.</div>
      </div>

      <!-- Comment -->
      <div class="mb-3">
        <label class="form-label">Any comment? *</label>
        <textarea name="comment" class="form-control" rows="4" placeholder="Enter your comment here..." maxlength="1000">{{ old('comment') }}</textarea>
        <div class="form-text">Optional - Maximum 1000 characters</div>
      </div>

      <button type="submit" class="btn btn-primary">Submit Registration</button>
    </form>
  </div>

  <script>
    document.getElementById('registrationForm').addEventListener('submit', function (event) {
      const form = event.target;
      form.classList.add('was-validated');
      let valid = true;

      const subscriptionGroup = document.getElementById('subscriptionGroup');
      const subscriptionSelected = form.querySelector('input[name="subscription"]:checked');
      if (!subscriptionSelected) {
        subscriptionGroup.classList.add('invalid');
        valid = false;
      } else {
        subscriptionGroup.classList.remove('invalid');
      }

      const itemsGroup = document.getElementById('itemsGroup');
      const itemsSelected = form.querySelectorAll('input[name="items[]"]:checked');
      if (itemsSelected.length === 0) {
        itemsGroup.classList.add('invalid');
        valid = false;
      } else {
        itemsGroup.classList.remove('invalid');
      }

      if (!valid || !form.checkValidity()) {
        event.preventDefault();
      }
    });
  </script>
</body>
</html>
