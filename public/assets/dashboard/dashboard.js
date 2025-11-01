
      let html5QrCode;
      let isScanning = false;

      function showTab(tabName) {
        // Stop scanner when leaving scanner tab
        if (isScanning && tabName !== 'scanner') {
          stopScanner();
        }

        const contents = document.querySelectorAll('.tab-content');
        contents.forEach((content) => content.classList.remove('active'));

        const buttons = document.querySelectorAll('.tab-btn');
        buttons.forEach((btn) => btn.classList.remove('active'));

        document.getElementById(tabName).classList.add('active');
        event.target.classList.add('active');
      }

      function startScanner() {
        const qrReader = document.getElementById('qr-reader');
        const startBtn = document.getElementById('startScanBtn');
        const stopBtn = document.getElementById('stopScanBtn');
        const userInfo = document.getElementById('userInfo');
        const scanResult = document.getElementById('scanResult');

        qrReader.style.display = 'block';
        startBtn.style.display = 'none';
        stopBtn.style.display = 'inline-block';
        userInfo.style.display = 'none';
        scanResult.style.display = 'none';

        html5QrCode = new Html5Qrcode('qr-reader');

        html5QrCode
          .start(
            { facingMode: 'environment' },
            {
              fps: 10,
              qrbox: { width: 250, height: 250 },
            },
            onScanSuccess,
            onScanError
          )
          .then(() => {
            isScanning = true;
          })
          .catch((err) => {
            console.error('Error starting scanner:', err);
            alert('Could not access camera. Please check permissions.');
            stopScanner();
          });
      }

      function stopScanner() {
        if (html5QrCode && isScanning) {
          html5QrCode
            .stop()
            .then(() => {
              isScanning = false;
              const qrReader = document.getElementById('qr-reader');
              const startBtn = document.getElementById('startScanBtn');
              const stopBtn = document.getElementById('stopScanBtn');

              qrReader.style.display = 'none';
              startBtn.style.display = 'inline-block';
              stopBtn.style.display = 'none';
            })
            .catch((err) => {
              console.error('Error stopping scanner:', err);
            });
        }
      }

      function onScanSuccess(decodedText, decodedResult) {
        console.log(`QR Code detected: ${decodedText}`);

        stopScanner();

        // Parse QR code data (assuming JSON format)
        try {
          const userData = JSON.parse(decodedText);
          displayUserInfo(userData);
        } catch (e) {
          // If not JSON, treat as simple user ID and fetch from database
          // For demo, we'll show mock data
          const mockUser = {
            name: 'Ahmed Mohamed Ali',
            email: 'ahmed@email.com',
            phone: '+20 101 234 5678',
            id: decodedText,
          };
          displayUserInfo(mockUser);
        }
      }

      function onScanError(errorMessage) {
        // Handle scan error silently (don't spam console)
      }

      function displayUserInfo(userData) {
        document.getElementById('userName').textContent =
          userData.name || 'N/A';
        document.getElementById('userEmail').textContent =
          userData.email || 'N/A';
        document.getElementById('userPhone').textContent =
          userData.phone || 'N/A';
        document.getElementById('userInfo').style.display = 'block';

        const scanResult = document.getElementById('scanResult');
        scanResult.innerHTML =
          '<div class="alert alert-success">✅ QR Code scanned successfully!</div>';
        scanResult.style.display = 'block';
      }

      function confirmAttendance() {
        const session = document.getElementById('sessionSelect').value;
        if (!session) {
          alert('Please select a session first');
          return;
        }

        const userName = document.getElementById('userName').textContent;
        const scanResult = document.getElementById('scanResult');

        scanResult.innerHTML = `<div class="alert alert-success">✅ Attendance confirmed for ${userName} in selected session!</div>`;

        // Reset after 2 seconds
        setTimeout(() => {
          document.getElementById('userInfo').style.display = 'none';
          document.getElementById('sessionSelect').value = '';
          scanResult.style.display = 'none';
        }, 2000);
      }

      function logout() {
        if (confirm('Are you sure you want to logout?')) {
          // Stop scanner if running
          if (isScanning) {
            stopScanner();
          }
          // In a real app, this would redirect to login page
          alert('Logout successful!');
          // window.location.href = '/login';
        }
      }
