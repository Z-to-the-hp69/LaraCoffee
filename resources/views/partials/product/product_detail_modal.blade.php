<!-- Product Detail Modal -->
<div class="program-modal modal fade" id="ProductDetailModal" tabindex="-1" role="dialog" aria-hidden="true"
  data-bs-keyboard="false" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content product-detail-modal">
            <button type="button" class="close-modal product-close-btn" data-bs-dismiss="modal" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
            <div class="container product-detail-shell">
                <div class="modal-body">
                    <div class="product-detail-head">
                        <p class="product-detail-kicker">Coffee Detail</p>
                        <h2 class="product-detail-title text-uppercase"></h2>
                        <div class="product-detail-chip-row">
                            <span class="product-detail-chip orientation"></span>
                            <span class="product-detail-chip product-detail-chip-muted">
                                <i class="bi bi-geo-alt"></i> Yangon Delivery
                            </span>
                        </div>
                    </div>

                    <div class="product-detail-grid">
                        <div class="product-detail-media">
                            <img id="modal-image" class="img-fluid d-block mx-auto" alt="" />
                        </div>
                        <div class="product-detail-body">
                            <h3 class="product-detail-subtitle">Description</h3>
                            <p class="description product-detail-description"></p>

                            <div class="product-detail-meta-grid">
                                <div class="product-meta-box price">
                                </div>
                                <div class="product-meta-box stock">
                                </div>
                                <div class="product-meta-box discount">
                                </div>
                            </div>

                            <div class="product-detail-actions">
                                <a id="modal-review-link" href="#" class="btn btn-outline-secondary">Reviews</a>
                                @can('create_order', App\Models\Order::class)
                                <a id="modal-order-link" href="#" class="btn btn-primary">Order Now</a>
                                @endcan
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-primary btn-xl j mt-4" data-bs-dismiss="modal" type="button"> Back to
                        Product List</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Product Detail Modal -->
