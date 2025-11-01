<div id="registration" class="tab-content active">
  <div class="stats-grid">
    <div class="stat-card">
      <h3>Total Registrations</h3>
      <div class="number">{{ $totalRegistrations }}</div>
    </div>
    <div class="stat-card">
      <h3>Confirmed</h3>
      <div class="number">{{ $confirmedRegistrations }}</div>
    </div>
    <div class="stat-card">
      <h3>Pending</h3>
      <div class="number">{{ $pendingRegistrations }}</div>
    </div>
  </div>

  <div class="search-box">
    <input type="text" id="searchInput" placeholder="🔍 Search by name, email, or phone..." onkeyup="searchTable()" />
  </div>

  <div class="card">
    <table id="registrationsTable">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>University</th>
          <th>Registration Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($registrations as $registration)
        <tr>
          <td>{{ $registration->full_name }}</td>
          <td>{{ $registration->email }}</td>
          <td>{{ $registration->phone }}</td>
          <td>{{ $registration->university }}</td>
          <td>{{ $registration->created_at->format('Y-m-d') }}</td>
          <td>
            @if($registration->status->value == 'registered')
              <span style="background: #10b981; color: white; padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 500; display: inline-block;">Registered</span>
            @else
              <span style="background: #f59e0b; color: white; padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 500; display: inline-block;">Pending</span>
            @endif
          </td>
          <td style="white-space: nowrap;">
            <button
              onclick="openDetailsModal('modal_{{ $registration->id }}')"
              style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-size: 13px; margin: 2px; transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: inline-block;"
              onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.2)';"
              onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(0,0,0,0.1)';">
              👁️ View
            </button>

            <button
              onclick="showPaymentImage('{{ asset($registration->payment_screenshot) }}')"
              style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-size: 13px; margin: 2px; transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: inline-block;"
              onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.2)';"
              onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(0,0,0,0.1)';">
              📷 Payment
            </button>

            {{-- <form method="POST" action="{{ route('dashboard.updateStatus', $registration->id) }}" style="display: inline-block; margin: 2px;">
              @csrf
              @method('PATCH')
              <select
                name="status"
                onchange="this.form.submit()"
                style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none; padding: 8px 12px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 500; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 0.2s; appearance: none; -webkit-appearance: none; -moz-appearance: none; padding-right: 30px; background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27white%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 8px center; background-size: 16px;"
                onmouseover="this.style.boxShadow='0 4px 8px rgba(0,0,0,0.2)';"
                onmouseout="this.style.boxShadow='0 2px 4px rgba(0,0,0,0.1)';">
                <option value="pending" {{ $registration->status->value == 'pending' ? 'selected' : '' }} style="background: white; color: #333;">Pending</option>
                <option value="registered" {{ $registration->status->value == 'registered' ? 'selected' : '' }} style="background: white; color: #333;">Registered</option>
              </select>
            </form> --}}
          </td>
        </tr>

        {{-- Modal --}}
        <div id="modal_{{ $registration->id }}" class="details-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; align-items: center; justify-content: center;">
          <div style="background: white; border-radius: 20px; max-width: 700px; width: 90%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 20px 20px 0 0; position: relative;">
              <h2 style="color: white; margin: 0; font-size: 24px;">📋 Registration Details</h2>
              <button
                onclick="closeDetailsModal('modal_{{ $registration->id }}')"
                style="position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.2); border: none; color: white; font-size: 28px; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; line-height: 1; transition: background 0.2s;"
                onmouseover="this.style.background='rgba(255,255,255,0.3)'"
                onmouseout="this.style.background='rgba(255,255,255,0.2)'">&times;</button>
            </div>

            <div style="padding: 30px;">
              <div style="display: grid; gap: 20px;">
                <div style="display: flex; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px;">
                  <strong style="min-width: 180px; color: #6b7280;">Full Name:</strong>
                  <span style="color: #111827; word-break: break-word;">{{ $registration->full_name }}</span>
                </div>

                <div style="display: flex; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px;">
                  <strong style="min-width: 180px; color: #6b7280;">Email:</strong>
                  <span style="color: #111827; word-break: break-word;">{{ $registration->email }}</span>
                </div>

                <div style="display: flex; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px;">
                  <strong style="min-width: 180px; color: #6b7280;">Phone:</strong>
                  <span style="color: #111827;">{{ $registration->phone }}</span>
                </div>

                <div style="display: flex; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px;">
                  <strong style="min-width: 180px; color: #6b7280;">University:</strong>
                  <span style="color: #111827; word-break: break-word;">{{ $registration->university }}</span>
                </div>

                <div style="display: flex; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px;">
                  <strong style="min-width: 180px; color: #6b7280;">Faculty/Major:</strong>
                  <span style="color: #111827; word-break: break-word;">{{ $registration->major }}</span>
                </div>

                <div style="display: flex; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px;">
                  <strong style="min-width: 180px; color: #6b7280;">Academic Year:</strong>
                  <span style="color: #111827;">{{ ucfirst($registration->academic_year) }}</span>
                </div>

                <div style="display: flex; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px;">
                  <strong style="min-width: 180px; color: #6b7280;">Governorate:</strong>
                  <span style="color: #111827;">{{ ucfirst(str_replace('_', ' ', $registration->governorate)) }}</span>
                </div>

                <div style="display: flex; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px;">
                  <strong style="min-width: 180px; color: #6b7280;">Subscription Type:</strong>
                  <span style="color: #111827;">{{ ucfirst($registration->subscription_type) }}</span>
                </div>

                <div style="display: flex; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px;">
                  <strong style="min-width: 180px; color: #6b7280;">Status:</strong>
                  @if($registration->status->value == 'registered')
                    <span style="background: #10b981; color: white; padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 500; display: inline-block;">Registered</span>
                  @else
                    <span style="background: #f59e0b; color: white; padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 500; display: inline-block;">Pending</span>
                  @endif
                </div>

                <div style="display: flex; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px;">
                  <strong style="min-width: 180px; color: #6b7280;">Registration Date:</strong>
                  <span style="color: #111827;">{{ $registration->created_at->format('Y-m-d H:i') }}</span>
                </div>
              </div>

              <div style="margin-top: 25px; background: #f9fafb; padding: 20px; border-radius: 12px;">
                <h4 style="margin: 0 0 15px 0; color: #374151; font-size: 16px;">Selected Items:</h4>
                <ul style="margin: 0; padding-left: 20px; color: #6b7280;">
                  @foreach($registration->items as $item)
                    <li style="margin-bottom: 8px;">{{ $item->name }}</li>
                  @endforeach
                </ul>
              </div>

              @if($registration->comment)
              <div style="margin-top: 20px; background: #fef3c7; padding: 20px; border-radius: 12px; border-left: 4px solid #f59e0b;">
                <h4 style="margin: 0 0 10px 0; color: #92400e; font-size: 16px;">Comment:</h4>
                <p style="margin: 0; color: #78350f; line-height: 1.6;">{{ $registration->comment }}</p>
              </div>
              @endif

              <div style="margin-top: 25px;">
                <h4 style="margin: 0 0 15px 0; color: #374151; font-size: 16px;">Payment Screenshot:</h4>
                <div style="text-align: center; background: #f3f4f6; padding: 15px; border-radius: 12px; cursor: pointer;" onclick="showPaymentImage('{{ asset($registration->payment_screenshot) }}')">
                  <img src="{{ asset($registration->payment_screenshot) }}" alt="Payment Screenshot" style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                  <p style="margin: 10px 0 0 0; color: #6b7280; font-size: 13px;">👆 Click to view full size</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        @empty
        <tr>
          <td colspan="7" style="text-align: center; padding: 40px; color: #9ca3af; font-size: 16px;">No registrations found</td>
        </tr>
        @endforelse
      </tbody>
    </table>

        <div class="mt-4">
        {{ $registrations->links('pagination::bootstrap-5') }}
        </div>

  </div>
</div>

{{-- Modal --}}
<div id="paymentImageModal" class="payment-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 10000; align-items: center; justify-content: center;">
  <div style="position: relative; max-width: 95%; max-height: 95vh; display: flex; flex-direction: column; align-items: center;">
    <button
      onclick="closePaymentModal()"
      style="position: absolute; top: -60px; right: 0; background: rgba(255,255,255,0.2); border: none; color: white; font-size: 36px; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; line-height: 1; transition: background 0.3s; z-index: 10001;"
      onmouseover="this.style.background='rgba(255,255,255,0.3)'"
      onmouseout="this.style.background='rgba(255,255,255,0.2)'">&times;</button>
    <img id="paymentImageSrc" src="" alt="Payment Screenshot" style="max-width: 100%; max-height: 95vh; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.5);">
  </div>
</div>

<script>
// ==================== Search Function ====================
function searchTable() {
  const input = document.getElementById('searchInput');
  const filter = input.value.toLowerCase();
  const table = document.getElementById('registrationsTable');
  const rows = table.getElementsByTagName('tr');

  for (let i = 1; i < rows.length; i++) {
    const cells = rows[i].getElementsByTagName('td');
    let found = false;

    for (let j = 0; j < 3 && j < cells.length; j++) {
      if (cells[j]) {
        const cellText = cells[j].textContent || cells[j].innerText;
        if (cellText.toLowerCase().indexOf(filter) > -1) {
          found = true;
          break;
        }
      }
    }

    rows[i].style.display = found ? '' : 'none';
  }
}

// ==================== Details Modal Functions ====================
function openDetailsModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }
}

function closeDetailsModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
  }
}

// ==================== Payment Image Modal Functions ====================
function showPaymentImage(imageSrc) {
  const modal = document.getElementById('paymentImageModal');
  const img = document.getElementById('paymentImageSrc');

  if (modal && img) {
    img.src = imageSrc;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }
}

function closePaymentModal() {
  const modal = document.getElementById('paymentImageModal');
  if (modal) {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
  }
}

// ==================== Global Click Handler ====================
window.addEventListener('click', function(event) {
  if (event.target.classList.contains('details-modal')) {
    event.target.style.display = 'none';
    document.body.style.overflow = 'auto';
  }

  if (event.target.classList.contains('payment-modal')) {
    event.target.style.display = 'none';
    document.body.style.overflow = 'auto';
  }
});

// ==================== ESC Key to Close Modals ====================
document.addEventListener('keydown', function(event) {
  if (event.key === 'Escape') {
    const detailsModals = document.querySelectorAll('.details-modal');
    detailsModals.forEach(modal => {
      modal.style.display = 'none';
    });

    const paymentModal = document.getElementById('paymentImageModal');
    if (paymentModal) {
      paymentModal.style.display = 'none';
    }

    document.body.style.overflow = 'auto';
  }
});
</script>
