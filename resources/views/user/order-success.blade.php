<x-userlayout title="Order Placed">
    <div class="container mt-13 mb-5 text-center">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm py-5">
                    <div class="card-body">
                        <!-- Success Icon -->
                        <div class="mb-4">
                            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#28a745" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>

                        <h2 class="blue mb-3">Your Order Has Been Placed!</h2>
                        <p class="mb-2">Thank you for your purchase.</p>
                        <p class="mb-4">Order ID: <strong>#{{ $order->id }}</strong></p>

                        <div class="order-summary mb-4 text-start mx-auto" style="max-width: 400px;">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Amount:</span>
                                <strong>${{ number_format($order->total, 2) }}</strong>
                            </div>
                            {{-- <div class="d-flex justify-content-between mb-2">
                                <span>Status:</span>
                                <span class="badge bg-warning">{{ ucfirst($order->status) }}</span>
                            </div> --}}
                            <div class="d-flex justify-content-between">
                                <span>Items:</span>
                                <strong>{{ $order->details->count() }}</strong>
                            </div>
                        </div>


                        <p class="mt-4 text-muted small">
                            Redirecting to home in <span id="countdown">5</span> seconds...
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Auto-redirect script -->
    <script>
        let seconds = 5;
        const countdownEl = document.getElementById('countdown');
        
        const timer = setInterval(function() {
            seconds--;
            countdownEl.textContent = seconds;
            
            if (seconds <= 0) {
                clearInterval(timer);
                window.location.href = "{{ route('home') }}";
            }
        }, 1000);
    </script>
</x-userlayout>