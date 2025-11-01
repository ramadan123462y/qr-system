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
            @if($registration->status == 'registered')
              <span class="badge registered">Registered</span>
            @else
              <span class="badge pending">Pending</span>
            @endif
          </td>
          <td>
            <button class="btn-action" onclick="viewDetails({{ $registration->id }})">👁️ View</button>
            <button class="btn-action" onclick="showPaymentImage('{{ $registration->payment_screenshot }}')">📷 Payment</button>

            <form method="POST" action="{{ route('dashboard.updateStatus', $registration->id) }}" style="display: inline;">
              @csrf
              @method('PATCH')
              <select name="status" onchange="this.form.submit()" class="status-select">
                <option value="pending" {{ $registration->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="registered" {{ $registration->status == 'registered' ? 'selected' : '' }}>Registered</option>
              </select>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" style="text-align: center;">No registrations found</td>
        </tr>
        @endforelse
      </tbody>
    </table>

    <div style="margin-top: 20px;">
      {{ $registrations->links() }}
    </div>
  </div>
</div>

<script>
function searchTable() {
  const input = document.getElementById('searchInput');
  const filter = input.value.toLowerCase();
  const table = document.getElementById('registrationsTable');
  const tr = table.getElementsByTagName('tr');

  for (let i = 1; i < tr.length; i++) {
    const td = tr[i].getElementsByTagName('td');
    let found = false;

    for (let j = 0; j < td.length - 1; j++) {
      if (td[j]) {
        const txtValue = td[j].textContent || td[j].innerText;
        if (txtValue.toLowerCase().indexOf(filter) > -1) {
          found = true;
          break;
        }
      }
    }

    tr[i].style.display = found ? '' : 'none';
  }
}

function viewDetails(id) {
  fetch(`/dashboard/registration/${id}`)
    .then(response => response.text())
    .then(html => {
      document.getElementById('modalBody').innerHTML = html;
      document.getElementById('detailsModal').style.display = 'flex';
    });
}
</script>
