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
         
 <h5>Create products</h5>
        <h5><a href="{{route('product.index')}}" class="btn btn-primary">Go Back</a></h5>  

     </div>
    
    <div class="card-body ">
<form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
 <div class="form-control">
    <label for="" class="mt=2 mb-2">Image</label>
    <x-text-input type="file" class="form-control" name="image" ></x-text-input>
</div>
<!-- Images -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">Images</label>
    <x-text-input type="file" class="form-control" name="images[]" multiple></x-text-input>
</div>

<!-- Name -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">Name</label>
    <x-text-input type="text" class="form-control" name="name" value="{{ old('name') }}"></x-text-input>
</div>

<!-- Price -->
<div class="form-control">
    <label for=""  class="mt=2 mb-2">Price</label>
    <x-text-input type="number" step="0.01" class="form-control" name="price" value="{{ old('price') }}"></x-text-input>
</div>

<!-- Colors -->
<div class="form-control" >
    <label for="">Colors</label>
   <x-select-input name="colors[]" multiple>
    <option value="">Select</option>
      <option value="red" {{ old('color') == 'red' ? 'selected' : '' }}>Red</option>
       <option value="black" {{ old('color') == 'black' ? 'selected' : '' }}>Black</option>
       <option value="yellow" {{ old('color') == 'yellow' ? 'selected' : '' }}>Yellow</option>
   </x-select-input>
</div>

<!-- Short Description -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">Short Description</label>
    <x-text-input type="text" class="form-control" name="short_description" value="{{ old('short_description') }}"></x-text-input>
</div>

<!-- Quantity -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">Quantity</label>
    <x-text-input type="number" class="form-control" name="qty" value="{{ old('qty') }}"></x-text-input>
</div>

<!-- SKU -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">SKU</label>
    <x-text-input type="text" class="form-control" name="sku" value="{{ old('sku') }}"></x-text-input>
</div>

<!-- Description -->
<div class="form-control">
    <label for="" class="mt=2 mb-2">Description</label>
    <textarea class="form-control" name="description" id="textarea#basic" rows="4" value="{{ old('description') }}"></textarea>
</div>


<x-primary-button>Submit</x-primary-button>
{{-- 
<button class="btn btn-primary">Submit</button> --}}

</form>
   
    </div>
   
    </section>




</x-app-layout>