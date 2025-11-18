@extends('layouts.master')






@section('content')






	
	
	<!-- breadcrumb-section -->
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						{{-- <p>Fresh and Organic</p> --}}
						<h1>  أراء العملاء  </h1>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end breadcrumb section -->

  {{-- <form method="POST" action="/storereviews"  id="fruitkha-contact" >

							@csrf()

                  



                        <div class="row g-3">
							 <div class="col-md-6">
                                    <div class="mb-3">
                                               
                                    <input type="text" name="name"  placeholder="  الإسم " id="name" class="form-control" value="{{ old('name') }}">
    
                                     @error('name')
                                         <div class="alert alert-danger mt-2">{{ $message }}</div>
                                     @enderror
                                        
                                    </div>
                             </div>
							 <div class="col-md-6">
                                    <div class="mb-3">
                                               
                                         <input type="text" name="address"   placeholder="  العنوان " id="address" class="form-control" value="{{ old('address') }}">
    
                                     @error('address')
                                         <div class="alert alert-danger mt-2">{{ $message }}</div>
                                     @enderror

                                    </div>
                             </div>
                        </div>



                        <div class="row g-3">
							 <div class="col-md-6">
                                    <div class="mb-3">
                                                <input type="phone" name="phone"  placeholder="  التليفون " id="phone" class=" form-control " value="{{ old('phone') }}">
               
                                                @error('phone')
                                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                @enderror
                                    </div>
							 </div>
							 <div class="col-md-6">
                                    <div class="mb-3">
                                                <input type="email" name="email" placeholder="  الإيميل " id="email" 
                                                class=" form-control " value="{{ old('email') }}">
               
                                                @error('email')
                                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                @enderror
                                    </div>
							 </div>
							    <div class="mb-3">
									<label for="image" class="form-label">ارفع صورتك (اختياري)</label>
									<input type="file" class="form-control" id="image" name="image" accept="image/*">
								</div>



			            </div>

							      <div class="mb-3">
                                             <textarea name="massage" id="massage" class="form-control" rows="5" 
											 placeholder="   اكتب رأيك هنا...  ">{{ old('massage') }}</textarea>
                                             @error('massage')
                                                 <div class="alert alert-danger mt-2">{{ $message }}</div>
                                             @enderror
                                  </div>
                                       
						
							              <div class="text-center mb-3">
                                              <button type="submit" class="btn btn-primary px-5">حفظ</button>
                                          </div>
</form> --}}
{{-- اضافة رأي --}}

<div class="container mt-5">

		<form action="{{ route('store.reviews') }}" method="POST" enctype="multipart/form-data">
			@csrf

					<div class="form-group">
						<label>الاسم</label>
						<input type="text" name="name" class="form-control" required>
					</div>

					<div class="form-group">
						<label>رقم الهاتف</label>
						<input type="number" name="phone" class="form-control" required>
					</div>

					<div class="form-group">
						<label>العنوان</label>
						<input type="text" name="address" class="form-control" required>
					</div>

					<div class="form-group">
						<label>البريد الإلكتروني</label>
						<input type="email" name="email" class="form-control" required>
					</div>

					<div class="form-group">
						<label>صورتك (اختياري)</label>
						<input type="file" name="image" class="form-control" accept="image/*">
					</div>

					<div class="form-group">
						<label>رأيك</label>
						<textarea name="massage" class="form-control" rows="4" required></textarea>
					</div>

					<button type="submit" class="btn btn-primary">إرسال</button>
		</form>


     
</div>



{{-- فريقنا  --}}
    <div class="mt-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">
						<h3>  فريقنا <span class="orange-text"></span></h3>
						{{-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p> --}}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-4 col-md-6">
					<div class="single-team-item">
						<div class="team-bg team-bg-1"></div>
						<h4>Jimmy Doe <span>Farmer</span></h4>
						<ul class="social-link-team">
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="single-team-item">
						<div class="team-bg team-bg-2"></div>
						<h4>Marry Doe <span>Farmer</span></h4>
						<ul class="social-link-team">
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
					<div class="single-team-item">
						<div class="team-bg team-bg-3"></div>
						<h4>Simon Joe <span>Farmer</span></h4>
						<ul class="social-link-team">
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>




{{-- اراء العملاء  --}}



<div class="testimonail-section mt-80 mb-150">
    <div class="container">
        <div class="row">

            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">
                    <h3> آراء <span class="orange-text"> العملاء </span></h3>
                </div>
            </div>

            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="testimonial-sliders">

                    @if($reviews->count() > 0)
                        @foreach ($reviews as $item)
                            <div class="single-testimonial-slider">
                                <div class="client-avater">
                                    @if ($item->image)
                                        <img src="{{ asset('uploads/reviews/' . $item->image) }}" style="width:250px; height:250px;">
                                    @else
                                        <img src="{{ asset('uploads/reviews/default.png') }}" style="width:250px; height:250px;">
                                    @endif
                                </div>
                                <div class="client-meta">
                                    <h3>{{ $item->name }}</h3>
                                    <p class="testimonial-body">{{ $item->massage }}</p>
                                    <div class="last-icon">
                                        <i class="fas fa-quote-right"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p>لا توجد آراء حتى الآن.</p>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

    


    












@endsection