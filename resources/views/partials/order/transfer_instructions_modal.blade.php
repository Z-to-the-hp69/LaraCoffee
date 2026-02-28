<!-- Transfer Instructions Modal -->
<div class="program-modal modal fade" id="TransferInstructionsModal" tabindex="-1" role="dialog" aria-hidden="true"
  data-bs-keyboard="false" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="close-modal" data-bs-dismiss="modal"><img src="{{ asset('storage/icons/close-icon.svg') }}"
          alt="Close Modal" />
      </div>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-12">
            <div class="modal-body">
              <h2>Myanmar Bank Transfer Instructions</h2>

              <p>We currently support manual transfer verification for these banks:</p>
              <ul>
                <li>KBZ Bank</li>
                <li>AYA Bank</li>
                <li>CB Bank</li>
                <li>UAB Bank</li>
              </ul>

              <h4>Steps</h4>
              <ol>
                <li>Choose <strong>Transfer Bank</strong> and select one of the listed banks.</li>
                <li>Transfer to the shown admin account number using ATM, internet banking, or mobile banking.</li>
                <li>Use the exact order total to avoid verification delays.</li>
                <li>Save your payment screenshot or transfer slip.</li>
                <li>Go to <strong>Order Data</strong> and upload your transfer proof.</li>
                <li>Admin will review and verify your payment.</li>
              </ol>

              <h4>Important Notes</h4>
              <ul>
                <li>Only one valid transfer proof is required per order.</li>
                <li>Upload a clear image that shows amount, account, and transfer time.</li>
                <li>If the amount does not match, approval may be delayed or rejected.</li>
              </ul>

              <button class="btn btn-info btn-xl j mt-4 float-end" data-bs-dismiss="modal" type="button">Back to
                Order</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Transfer Instructions Modal -->
