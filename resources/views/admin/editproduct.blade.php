@extends('layouts.master')







@section('content')


	<div class="search-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					
					<span class="close-btn"><i class="fas fa-window-close"></i></span>
					<div class="search-bar">
						<div class="search-bar-tablecell">
							<h3>Search For:</h3>
							<input type="text" placeholder="Keywords">
							<button type="submit">Search <i class="fas fa-search"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end search arewa -->
	
	<!-- breadcrumb-section -->
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						{{-- <p>Fresh and Organic</p> --}}
						<h1>  تعديل المنتج </h1>
					</div>
				</div>
			</div>
		</div>
	</div>






<div class=" mt-5">
						<form method="POST" action="/storproduct"  enctype="multipart/form-data" class="container" id="fruitkha-contact" >

							@csrf()

                             <div class="mb-3" style="width:48%">
                                    
                                     <input type="hidden" name="id" id="id" class="form-control" value="{{$product -> id }}">
    


							<div class="mb-3" style="width:48%">
                                     <label for="name" class="form-label">اسم المنتج</label>
                                     <input type="text" name="name" id="name" class="form-control" value="{{$product -> name }}">
    
                                     @error('name')
                                         <div class="alert alert-danger mt-2">{{ $message }}</div>
                                     @enderror
                           </div>

                        <div class="row g-3">
                             <div class="col-md-6">
                                    <div class="mb-3">

                                                <label for="price" class="form-label"> السعر  </label>
                                                <input type="number" name="price" id="price" class=" form-control me-2" value="{{ $product -> price }}">
               
                                                @error('price')
                                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                @enderror
                                      </div>
							 </div>

                                  
							 <div class="col-md-6">
                                    <div class="mb-3">

                                         
                                                <label for="count" class="form-label"> الكميه  </label>
                                                <input type="number" name="count" id="count" class=" form-control " value="{{$product -> count }}">
               
                                                @error('count')
                                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                @enderror
                                    </div>
							 </div>
			            </div>

							      <div class="mb-3">
                                             <label for="description" class="form-label">الوصف</label>
                                             <textarea name="description" id="description" class="form-control" rows="5" 
											 placeholder="اكتب الوصف هنا...">{{$product -> description }}</textarea>
                                             @error('description')
                                                 <div class="alert alert-danger mt-2">{{ $message }}</div>
                                             @enderror
                                  </div>
                                        <div>
								          <select class="form-control mb-3" name="section_id" id="section_id">
                                               @foreach ($allsection as $item)

                                                    @if ($item->id == $product-> section_id)
									        	        <option value="{{ $item-> id }}" selected>{{ $item->name }}</option>

														 @else{  
									        	        <option value="{{ $item-> id }}">{{ $item->name }}</option>
														 }
													@endif
        
									           @endforeach
								          </select>
										</div>


                                          <div>

                                             <input type="file" class="form-control mb-3" name="photo" id="photo">

                                             @error('photo')
                                                 <div class="alert alert-danger mt-2">{{ $message }}</div>
                                             @enderror

                                        </div>


										@if ($product->image)
                                                <div class="mb-3">
                                                    <label class="form-label">الصورة الحالية</label><br>
                                                    <img src="{{ asset('uploads/' . $product->image) }}" width="150" class="rounded shadow mb-3">
                                                </div>
                                            @endif


						
							              <div class="text-center mb-3">
                                              <button type="submit" class="btn btn-primary px-5">حفظ</button>
                                          </div>
						</form>
					</div>



@endsection