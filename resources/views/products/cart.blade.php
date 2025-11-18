@extends('layouts.auth')

@section('content')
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
                    <div class="cart-buttons">
                        <a href="/CompleteOrder" class="boxed-btn black">Check Out</a>
                        <a href="/previousorder" class="boxed-btn black">Previous Order</a>
                    </div>
                   
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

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
                    updateTotals(); // ✅ تحدّث الإجمالي بعد الحذف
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
                    updateTotals(); // ✅ تحدّث الإجمالي بعد حذف الكل
                }
            });
        });
    });
});

// 🔁 تحديث الإجمالي مباشرة بدون Reload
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
</script>
