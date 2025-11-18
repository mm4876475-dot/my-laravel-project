@extends('layouts.master')





@section('content')


	<!-- end search arewa -->
	
	<!-- breadcrumb-section -->
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						{{-- <p>Fresh and Organic</p> --}}
						<h1>الأقسام</h1>
					</div>
				</div>
			</div>
		</div>
	</div>



<div class="row">
					   
                     @foreach ($sections as $item)

				        <div class="col-lg-4 col-md-6 text-center">
				        	<div class="single-product-item">
				        		<div class="product-image">
				        			<a href="/product/{{ $item->id }}">
										<img src="{{ asset('assets/img/products/' . $item->image)}}" style="width:250px; height:250px;"></a>
				        		</div>
				        		<h3>{{ $item-> name }}</h3>
				        		
				        		
				        	</div>
				        </div>
						 
					 @endforeach

			
				
				
			</div>  




@endsection







