@extends('layouts.master')







@section('content')

<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						{{-- <p>Fresh and Organic</p> --}}
						<h1>  إضافة منتج </h1>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	



@if (auth()->check())

<!-- breadcrumb-section -->
	



    <div class="container mt-5">
						<form method="POST" action="/storproduct"  id="fruitkha-contact" enctype="multipart/form-data">

							@csrf()
							<div class="mb-3" style="width:48%">
                                     <label for="name" class="form-label">اسم المنتج</label>
                                     <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}">
    
                                     @error('name')
                                         <div class="alert alert-danger mt-2">{{ $message }}</div>
                                     @enderror
                           </div>

                        <div class="row g-3">
                             <div class="col-md-6">
                                    <div class="mb-3">

                                                <label for="price" class="form-label"> السعر  </label>
                                                <input type="number" name="price" id="price" class=" form-control me-2" value="{{ old('price') }}">
               
                                                @error('price')
                                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                @enderror
                                      </div>
							 </div>

                                  
							 <div class="col-md-6">
                                    <div class="mb-3">

                                         
                                                <label for="count" class="form-label"> الكميه  </label>
                                                <input type="number" name="count" id="count" class=" form-control " value="{{ old('count') }}">
               
                                                @error('count')
                                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                                @enderror
                                    </div>
							 </div>
			            </div>

							      <div class="mb-3">
                                             <label for="description" class="form-label">الوصف</label>
                                             <textarea name="description" id="description" class="form-control" rows="5" 
											 placeholder="اكتب الوصف هنا...">{{ old('description') }}</textarea>
                                             @error('description')
                                                 <div class="alert alert-danger mt-2">{{ $message }}</div>
                                             @enderror
                                  </div>
                                        <div>
								          <select class="form-control mb-3" name="section_id" id="section_id">
                                               @foreach ($allsection as $item)
        
									        	        <option value="{{ $item-> id }}">{{ $item->name }}</option>
        
									           @endforeach
								          </select>
										</div>

                                        <div>
                                          <input type="file" class="form-control mb-3" name="photos[]" id="photos" multiple>

                                           @error('photos')
                                               <div class="alert alert-danger mt-2">{{ $message }}</div>
                                           @enderror
                                        </div>


						
							              <div class="text-center mb-3">
                                              <button type="submit" class="btn btn-primary px-5">حفظ</button>
                                          </div>
						</form>
</div>

    

@else

   status: you are not authontication 

@endif






@endsection