<x-app-layout>
     <section >
        <div class="container mt-5">
            @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


    

    <div class="card">
 <h4 class="mt-5 text-primary"> Dashboard</h4>
     <div class="card-header d-flex justify-content-between">
         
 <h5>Update products</h5>
        <h5><a href="{{route('product.index')}}" class="btn btn-primary">Go Back</a></h5>  

     </div>
    
    <div class="card-body ">
<form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
 <div class="form-control">
    <div>
        <img style="width:100px !important" src="{{ asset($product->image) }}" alt="">
    </div>
    <label for="" class="mt=2 mb-2">Image</label>
    <x-text-input type="file" class="form-control" name="image" ></x-text-input>
</div>
<!-- Images -->
<div class="form-control">

    @foreach ($product->images as $image)
    <div>
        <img style="width:100px !important" src="{{ asset($image->path)}}" alt="">
    </div>
 @endforeach


    <label for="" class="mt=2 mb-2">Images</label>
    <x-text-input type="file" class="form-control" name="images[]" multiple></x-text-input>
</div>
 
<!-- Name -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">Name</label>
    <x-text-input type="text" class="form-control" name="name"  value="{{$product->name}}"></x-text-input>
</div>

<!-- Price -->
<div class="form-control">
    <label for=""  class="mt=2 mb-2">Price</label>
    <x-text-input type="number" step="0.01" class="form-control" name="price" value="{{ $product->price ?? '' }}"></x-text-input>
</div>

<!-- Colors : It has some works to do with colors selection and displaying data for the editing from the create page.-->
<div class="form-control" >
    <label for="">Colors</label>
   <x-select-input name="colors[]" multiple>
    <option value="">Select</option>
      <option  @selected(in_array('red', $colors)) value="red">Red</option>
      <option  @selected(in_array('black', $colors)) value="black">Black</option>
      <option  @selected(in_array('yellow', $colors)) value="blue">Yellow</option>

       {{-- <option value="black" {{ old('color') == 'black' ? 'selected' : '' }}>Black</option>
       <option value="green" {{ old('color') == 'green' ? 'selected' : '' }}>Green</option> --}}
   </x-select-input>
</div>

<!-- Short Description -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">Short Description</label>
    <x-text-input type="text" class="form-control" name="short_description" value="{{ $product->short_description ?? ''}}"></x-text-input>
</div>

<!-- Quantity -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">Quantity</label>
    <x-text-input type="number" class="form-control" name="qty" value="{{ $product->qty ?? ''}}"></x-text-input>
</div>

<!-- SKU -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">SKU</label>
    <x-text-input type="text" class="form-control" name="sku" value="{{ $product->sku ?? ''}}"></x-text-input>
</div>

<!-- Description -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">Description</label>
    <textarea class="form-control" name="description" id="textarea#basic" rows="4"  value="{{ $product->description ?? ''}}"></textarea>
</div>


<x-primary-button>Submit</x-primary-button>
{{-- 
<button class="btn btn-primary">Submit</button> --}}

</form>
   
    </div>
   
    </section>




</x-app-layout>