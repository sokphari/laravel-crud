@extends('master')
@section('title','Home')
@section('content')
    <div class="max-w-md mx-auto">
        @if(session('success'))
            <div id="alert-message" style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 10px;">
                {{ session('success') }}
            </div>

        @endif
        @if(session('error'))
            <div id="alert-message" style="background-color: #d4edda; color: #e93010; padding: 10px; border-radius: 4px; margin-bottom: 10px;">
                {{ session('error') }}
            </div>

        @endif
                <div class="bg-white rounded-lg shadow-md p-6 mt-8">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-2" id="title">

            </h2>
            </div>
            <form class="space-y-6" method="post" action="{{route('addProduct')}}" enctype="multipart/form-data">
                @csrf
                 @isset($product)
                 <input type="hidden" name="id" id="" value="{{$product->id}}">

                        @endisset

                <div>
                    <label for="productName" class="block text-sm font-medium text-gray-700 mb-2">
                        Product Name
                    </label>
                    <input
                        type="text"
                        id="productName"
                        name="name"
                        @isset($product)
                            value="{{$product->name}}"
                        @endisset

                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                        placeholder="Enter product name"
                    >
                </div>
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                        Price
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">$</span>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            step="0.01"
                            min="0"
                             @isset($product)
                            value="{{$product->price}}"
                        @endisset
                            class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                            placeholder="0.00"
                        >
                    </div>
                </div>

                <div>
                    <label for="productImage" class="block text-sm font-medium text-gray-700 mb-2">
                        Product Image
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">$</span>
                        <input
                            type="file"
                            id="image"
                            name="image"

                            class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"

                        >
                        <input type="hidden" name="old_image"  @isset($product)
                            value="{{$product->image}}"
                        @endisset>
                    </div>

                   
                </div>
                <div class="pt-4">
                    <input
                        type="submit"
                        id="add"
                        value="Add Product"
                        name="btn"
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors font-medium"
                    >


                    </input>
                    <input
                    id="edit"
                    name="btn"
                        type="submit"
                        value="Edit Product"
                        class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors font-medium"
                    >



                </div>

            </form>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
                // Wait 3 seconds, then hide the alert
                setTimeout(function () {
                    const alert = document.getElementById('alert-message');
                    if (alert) {
                        alert.style.display = 'none';
                    }
                }, 3000);
                $(document).ready(function(){
                    let url=window.location.href;
                    if(url=="http://127.0.0.1:8000/show-form-product"){
                        $('#title').html('Add Product');
                        $('#edit').hide()
                        $('#add').show()
                    }else{
                        $('#title').html('Edit Product');
                        $('#edit').show()
                        $('#add').hide()
                    }
                })
            </script>
@endsection
