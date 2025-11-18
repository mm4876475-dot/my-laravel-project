@extends('layouts.auth')





@section('content')




	<!-- check out section -->
	{{-- <div class="checkout-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="checkout-accordion-wrap">
						<div class="accordion" id="accordionExample">
						  <div class="card single-accordion">
						    <div class="card-header" id="headingOne">
						      <h5 class="mb-0">
						        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
						          Billing Address
						        </button>
						      </h5>
						    </div>

						    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
						      <div class="card-body">
						        <div class="billing-address-form">
						        	<form action="/StoreOrder" method="POST" id="store_order" name="store_order">
                                        @csrf
						        		<p><input type="text" required id="name" name="name" placeholder="Name"></p>
						        		<p><input type="email" required id="email" name="email" placeholder="Email"></p>
						        		<p><input type="text" required id="address" name="address" placeholder="Address"></p>
						        		<p><input type="tel" required id="phone" name="phone" placeholder="Phone"></p>
						        		<p><textarea name="note" id="note" cols="30" rows="10" placeholder="Say Something"></textarea></p>
						        	</form>
						        </div>
						      </div>
						    </div>
						  </div>
						  
						  <div class="card single-accordion">
						    <div class="card-header" id="headingThree">
						      <h5 class="mb-0">
						        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
						          Card Details
						        </button>
						      </h5>
						    </div>
						    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
						      <div class="card-body">
						        <div class="card-details">



                                                <div class="cart-section mt-150 mb-150">
                                                    <div class="container">
                                                        <div class="row">
                                                            <div class="col-lg-8 col-md-12">
                                                                <div class="cart-table-wrap">
                                                                    <table class="cart-table">
                                                                                    <thead class="cart-table-head">
                                                                                    <tr class="table-head-row">
                                                                                        <th>إزالة واحد</th>
                                                                                        <th>إزالة الكل</th>
                                                                                        <th class="product-image">صورة المنتج</th>
                                                                                        <th class="product-name">اسم المنتج</th>
                                                                                        <th class="product-price">سعر المنتج</th>
                                                                                        <th class="product-quantity">عدد المنتج</th>
                                                                                        <th class="product-total">إجمالي سعر المنتج</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @foreach ($cartproducts as $item)
                                                                                    <tr class="table-body-row" id="cart-item-{{ $item->id }}">
                                                                                        <td>
                                                                                            <button class="btn btn-warning btn-sm remove-one" data-id="{{ $item->id }}">−</button>
                                                                                        </td>
                                                                                        <td>
                                                                                            <button class="btn btn-danger btn-sm remove-all" data-id="{{ $item->id }}">🗑️</button>
                                                                                        </td>
                                                                                        <td class="product-image">
                                                                                            <img src="{{ asset('uploads/' . $item->product->image) }}" style="width:100px; height:100px;">
                                                                                        </td>
                                                                                <td class="product-name">{{ $item->product->name }}</td>
                                                                                <td class="product-price">{{ number_format($item->product->price, 2) }}$</td>
                                                                                <td class="product-quantity" id="count-{{ $item->id }}">{{ $item->count }}</td>
                                                                                <td class="product-total" id="total-{{ $item->id }}">
                                                                                    {{ number_format($item->product->price * $item->count, 2) }}$
                                                                                </td>
                                                                            </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-4">
                                                                <div class="total-section">
                                                                    <table class="total-table">
                                                                        <thead class="total-table-head">
                                                                            <tr class="table-total-row">
                                                                                <th>Total</th>
                                                                                <th>Price</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr class="total-data">
                                                                                <td><strong>إجمالي سعر المنتجات:</strong></td>
                                                                                <td id="total-price">
                                                                                    {{ number_format($cartproducts->sum(fn($item) => $item->product->price * $item->count), 2) }}$
                                                                                </td>
                                                                            </tr>
                                                                            <tr class="total-data">
                                                                                <td><strong>إجمالي المنتجات:</strong></td>
                                                                                <td id="total-count">
                                                                                    {{ $cartproducts->sum('count') }}
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>






						        </div>
						      </div>
						    </div>
						  </div>
						</div>

					</div>
				</div>
                      <div class="cart-buttons text-center mt-4">
                          <button id="placeOrderBtn" type="button" class="boxed-btn black">Place Order</button>
                      </div>
				
			</div>
		</div>
	</div> --}}
	<!-- end check out section -->



    <div class="checkout-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
                  <div class="checkout-accordion-wrap">
						<div class="accordion" id="accordionExample">
                              
                            @foreach ($Orders as $item )
                            <div class="card single-accordion">
						    <div class="card-header" id="headingOne">
						      <h5 class="mb-0">
						        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
						          Order Number {{ $item-> id }}
						        </button>
						      </h5>
						    </div>

						    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
						      <div class="card-body">
						        <div class="billing-address-form">
						        	<form action="">
                                        @csrf
						        		<p><input type="tel" value=" تم إنشاء الأوردر بتاريخ  : {{ $item -> created_at }}" required id="phone" name="phone" placeholder="Phone"></p>
						        		<p><input type="text" value="{{ $item -> name }}" required id="name" name="name" placeholder="Name"></p>
						        		<p><input type="email" value="{{ $item -> email }}" required id="email" name="email" placeholder="Email"></p>
						        		<p><input type="text" value="{{ $item -> adress }}" required id="address" name="address" placeholder="Address"></p>
						        		<p><input type="tel" value="{{ $item -> phone }}" required id="phone" name="phone" placeholder="Phone"></p>
						        		<p><textarea name="note" id="note" cols="30" rows="10" placeholder="Say Something">{{ $item-> note }}</textarea></p>
						        	</form>
           
                                <div class="row">
                                    <div class="col-lg-8 col-md-12">
                                        <div class="cart-table-wrap">
                                            <table class="cart-table">
                                                            <thead class="cart-table-head">
                                                            <tr class="table-head-row">
                                                                <th>إزالة واحد</th>
                                                                <th>إزالة الكل</th>
                                                                <th class="product-image">صورة المنتج</th>
                                                                <th class="product-name">اسم المنتج</th>
                                                                <th class="product-price">سعر المنتج</th>
                                                                <th class="product-quantity">عدد المنتج</th>
                                                                <th class="product-total">إجمالي سعر المنتج</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($item ->OrderDetails as $detail)
                                                            <tr class="table-body-row" id="cart-item-{{ $detail->id }}">
                                                                <td>
                                                                    <button class="btn btn-warning btn-sm remove-one" data-id="{{ $detail->id }}">−</button>
                                                                </td>
                                                                <td>
                                                                    <button class="btn btn-danger btn-sm remove-all" data-id="{{ $detail->id }}">🗑️</button>
                                                                </td>
                                                                <td class="product-image">
                                                                    <img src="{{ asset('uploads/' . $detail->product->image) }}" style="width:100px; height:100px;">
                                                                </td>
                                                        <td class="product-name">{{ $detail->product->name }}</td>
                                                        <td class="product-price">{{ number_format($detail->product->price, 2) }}$</td>
                                                        <td class="product-quantity" id="count-{{ $detail->id }}">{{ $detail->count }}</td>
                                                        <td class="product-total" id="total-{{ $detail->id }}">
                                                            {{ number_format($detail->product->price * $detail->count, 2) }}$
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                <div class="col-lg-4">
                                    <div class="total-section">
                                        <table class="total-table">
                                            <thead class="total-table-head">
                                                <tr class="table-total-row">
                                                    <th>Total</th>
                                                    <th>Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                 <tr class="total-data">
                                                     <td><strong>إجمالي سعر المنتجات:</strong></td>
                                                     <td id="total-price">
                                                         {{ number_format($item->OrderDetails->sum(fn($d) => $d->product->price * $d->count), 2) }}$
                                                     </td>
                                                 </tr>
                                                 <tr class="total-data">
                                                     <td><strong>إجمالي المنتجات:</strong></td>
                                                     <td id="total-count">
                                                         {{ $item->OrderDetails->sum('count') }}
                                                     </td>
                                                 </tr>
                                             </tbody>

                                        </table>
                                        
                                    </div>
                                </div>




                                </div>

						        </div>
						      </div>
						    </div>
						  </div>


                          @endforeach
						  
						
						</div>

					</div>



                        </div>
                  </div>


                </div>
            </div>
        </div>
    </div>


    @endsection


    @section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrf = '{{ csrf_token() }}';

    // 🟡 حذف منتج واحد
    document.querySelectorAll('.remove-one').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;

            fetch(`/cart/remove-one/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    const countEl = document.getElementById(`count-${id}`);
                    const totalEl = document.getElementById(`total-${id}`);
                    const pricePerOne = parseFloat(totalEl.textContent) / parseInt(countEl.textContent);

                    let newCount = parseInt(countEl.textContent) - 1;
                    if (newCount > 0) {
                        countEl.textContent = newCount;
                        totalEl.textContent = (pricePerOne * newCount).toFixed(2) + '$';
                    } else {
                        document.getElementById(`cart-item-${id}`).remove();
                    }
                    updateTotals(); // ✅ تحديث الإجمالي بعد الحذف
                }
            });
        });
    });

    // 🔴 حذف كل الكمية
    document.querySelectorAll('.remove-all').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;

            fetch(`/cart/remove-all/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById(`cart-item-${id}`).remove();
                    updateTotals();
                }
            });
        });
    });

    // 🟢 زر إرسال الطلب
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    const form = document.getElementById('store_order');

    placeOrderBtn.addEventListener('click', function(e) {
        e.preventDefault();

        const formData = new FormData(form);

        fetch('{{ route("StoreOrder") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'تم إرسال الطلب بنجاح!',
                    text: data.message,
                    confirmButtonText: 'حسناً'
                });

                form.reset();
                document.querySelector('tbody').innerHTML = '';
                document.getElementById('total-price').textContent = '0$';
                document.getElementById('total-count').textContent = '0';
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ!',
                    text: data.message,
                    confirmButtonText: 'حسناً'
                });
            }
        })
        .catch(() => {
            Swal.fire({
                icon: 'error',
                title: 'خطأ في الاتصال!',
                text: 'تعذر الاتصال بالسيرفر، حاول مرة أخرى.',
                confirmButtonText: 'موافق'
            });
        });
    });

    // 🔁 تحديث الإجماليات
    function updateTotals() {
        let totalPrice = 0;
        let totalCount = 0;

        document.querySelectorAll('.table-body-row').forEach(row => {
            const priceText = row.querySelector('.product-total')?.textContent || "0";
            const countText = row.querySelector('.product-quantity')?.textContent || "0";

            const price = parseFloat(priceText.replace('$', '')) || 0;
            const count = parseInt(countText) || 0;

            totalPrice += price;
            totalCount += count;
        });

        document.getElementById('total-price').textContent = totalPrice.toFixed(2) + '$';
        document.getElementById('total-count').textContent = totalCount;
    }
});
</script>











