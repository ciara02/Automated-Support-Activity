<!-- Modal -->
<style>
#cash-request-table tbody tr {
    cursor: pointer; 
}
#cash-request-table tbody tr:hover {
    background-color: #f5f5f5;
}
</style>

<div class="modal fade" id="cashRequestModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cash Advance Request History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="modalLoading" class="text-center py-3" style="display: none;">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2">Loading history...</p>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Action</th>
                <th>Performed By</th>
                <th>Performed At</th>
                <th>Comments</th>
              </tr>
            </thead>
            <tbody id="modalHistoryBody">
              <tr><td colspan="4">No history loaded.</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

