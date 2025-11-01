   <div id="scanner" class="tab-content">
        <div class="scanner-section">
          <div class="scanner-box">
            <h2 style="margin-bottom: 15px; color: #1e293b">QR Code Scanner</h2>
            <p style="color: #64748b; margin-bottom: 25px">
              Scan attendee QR code to check them in
            </p>

            <div id="qr-reader" style="display: none"></div>

            <button
              class="btn btn-primary"
              id="startScanBtn"
              onclick="startScanner()"
            >
              📷 Start Camera
            </button>
            <button
              class="btn btn-danger"
              id="stopScanBtn"
              onclick="stopScanner()"
              style="display: none; margin-left: 10px"
            >
              ⏹️ Stop Camera
            </button>
          </div>

          <div id="scanResult" style="display: none"></div>

          <div class="user-info" id="userInfo" style="display: none">
            <h3>✅ Scan Successful!</h3>
            <p><strong>Name:</strong> <span id="userName"></span></p>
            <p><strong>Email:</strong> <span id="userEmail"></span></p>
            <p><strong>Phone:</strong> <span id="userPhone"></span></p>

            <select class="select-session" id="sessionSelect">
              <option value="">Select Session...</option>
              <option value="main">Main Hall</option>
              <option value="workshop">Workshop Room</option>
              <option value="discussion">Discussion Room</option>
              <option value="training">Training Room</option>
            </select>

            <button
              class="btn btn-success"
              style="width: 100%; margin-top: 15px"
              onclick="confirmAttendance()"
            >
              ✓ Confirm Attendance
            </button>
          </div>
        </div>
      </div>