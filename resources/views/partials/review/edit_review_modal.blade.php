<div class="modal fade" id="EditReviewModal" tabindex="-1" aria-labelledby="EditReviewModalLabel" aria-hidden="true"
  data-bs-keyboard="false" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content edit-review-modal-content">
      <div class="modal-header edit-review-modal-header">
        <h5 class="modal-title" id="EditReviewModalLabel">Edit Review</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form method="post" id="form_edit_review"> {{-- define action in js --}}
        @csrf
        <div class="modal-body edit-review-modal-body">
          <p class="edit-review-caption mb-1">Choose a rating</p>
          <p class="edit-review-subcaption">Update your score and comment to help other customers.</p>

          <!-- star rating -->
          <div class="rating-wrapperr edit-rating-wrapper">

            <!-- star 5 -->
            <input type="radio" id="5-star-rating-edit" name="rating" value="5">
            <label for="5-star-rating-edit" class="star-rating" onclick="isClickStar(5)">
              <i class="fas fa-star d-inline-block"></i>
            </label>

            <!-- star 4 -->
            <input type="radio" id="4-star-rating-edit" name="rating" value="4">
            <label for="4-star-rating-edit" class="star-rating star" onclick="isClickStar(4)">
              <i class="fas fa-star d-inline-block"></i>
            </label>

            <!-- star 3 -->
            <input type="radio" id="3-star-rating-edit" name="rating" value="3">
            <label for="3-star-rating-edit" class="star-rating star" onclick="isClickStar(3)">
              <i class="fas fa-star d-inline-block"></i>
            </label>

            <!-- star 2 -->
            <input type="radio" id="2-star-rating-edit" name="rating" value="2">
            <label for="2-star-rating-edit" class="star-rating star" onclick="isClickStar(2)">
              <i class="fas fa-star d-inline-block"></i>
            </label>

            <!-- star 1 -->
            <input type="radio" id="1-star-rating-edit" name="rating" value="1">
            <label for="1-star-rating-edit" class="star-rating star" onclick="isClickStar(1)">
              <i class="fas fa-star d-inline-block"></i>
            </label>
          </div>

          <div class="mb-3">
            <label for="review_edit" class="col-form-label edit-review-caption mb-2">Your review</label>
            <textarea class="form-control modern-review-input" name="review_edit" id="review_edit" rows="4"
              placeholder="Tell us what changed in your experience..."></textarea>
            <div class="text-danger" id="message_edit_review"></div>
          </div>
        </div>
        <div class="modal-footer edit-review-modal-footer">
          <button type="button" class="btn btn-outline-secondary modern-review-btn" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-dark modern-review-submit mt-2" id="button_edit_review">Update
            Review</button>
        </div>
      </form>
    </div>
  </div>
</div>
