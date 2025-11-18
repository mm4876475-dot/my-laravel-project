

<link rel="stylesheet" href="{{ asset('assets/css/jquery.css') }}">


<script src="{{ asset('assets/js/jQuery v3.7.1.js')}}"></script>
<script src="{{ asset('assets/js/jquery.js')}}"></script>

@extends('layouts.admin')



@section('content')


	<!-- breadcrumb-section -->
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
					
						<h1>  المنتجات  </h1>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end breadcrumb section -->


     
    <div class=" text-right">
        <a href="/addproduct" class="btn btn-danger mt-6 mb-6 w-50">
            إضافة المنتج 
           
        </a>
    </div>



    


{{-- <div class="container"> --}}
<div class="container mt-5" style="margin-left:240px; width:calc(100% - 240px)">
    
<table id="myTable" class="display mt-5 mb-5">
    <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>image</th>
            <th>Price</th>
            <th>Count</th>
            <th>Description</th>
            <th>Section_id</th>
            <th>action</th>
            <th> image  </th>
            
        </tr>
    </thead>
    <tbody>
        @foreach ( $products as $item )
            <tr>
                 <td>{{ $item ->id }}</td>
                 <td>{{ $item ->name }}</td>
                 <td>
                    <img src="{{ asset('uploads/' . $item->image) }}"
										   style="width:100px; height:100px;">
                 </td>
                 <td>{{ $item ->price }}</td>
                 <td>{{ $item ->count }}</td>
                 <td>{{ $item ->description }}</td>
                 <td>
				   
                    {{ $item->section ? $item->section->name : 'بدون قسم' }}
                      
                 </td>
                <td
                     style="display: flex; flex-direction: column; gap: 10px;">
                        <a href="/editproduct/{{ $item->id }}" class="btn btn-primary ">
                            تعديل المنتج
                        </a>

                        <a href="/productstable/{{ $item->id }}" class="btn btn-danger ">
                            حذف المنتج
                        </a>
                </td>

                <td>
                        <a href="/addproductimages/{{ $item->id }}" class="btn btn-success">
                            إضافة صورة للمنتج
                        </a>
                </td>

	
                
                 
                 
            </tr>
        @endforeach
        
       
    </tbody>
</table>
</div>

<script>
      $(document).ready( function (){

            let table = new DataTable('#myTable');

      })

      

</script>







@endsection