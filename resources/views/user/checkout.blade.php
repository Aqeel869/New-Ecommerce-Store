<x-userlayout title="Checkout">
    <div class="container mt-13 mb-5">
        <div class="row">
            <div class="col-lg-8 col-12 mb-4">
                <h2 class="mb-4 blue">Checkout</h2>

                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Contact Information</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Shipping Information</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Shipping Address</label>
                                <textarea name="shipping_address" class="form-control" rows="3" required>{{ old('shipping_address') }}</textarea>
                                @error('shipping_address')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Billing Address</label>
                                <textarea name="billing_address" class="form-control" rows="3" required>{{ old('billing_address') }}</textarea>
                                @error('billing_address')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="checkout-btn w-100">Place Order</button>
                </form>
            </div>

            <div class="col-lg-4 col-12">
                <div class="cart-summary">
                    <div class="summary-title">Order Summary</div>

                    @foreach($cartItems as $item)
                        <div class="summary-row">
                            <span class="summary-label">{{ $item->name }} x{{ $item->quantity }}</span>
                            <span class="summary-value">${{ number_format($item->price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach

                    <div class="summary-row">
                        <span class="summary-label">Subtotal:</span>
                        <span class="summary-value">${{ number_format($subtotal, 2) }}</span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Shipping:</span>
                        <span class="summary-value shipping-free">Free</span>
                    </div>

                    <div class="summary-total">
                        <span>Total:</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-userlayout>