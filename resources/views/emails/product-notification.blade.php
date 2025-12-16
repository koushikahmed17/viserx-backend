<x-mail::message>
# @if($action === 'created')
New Product Created
@else
Product Updated
@endif

@if($action === 'created')
A new product has been created in the system.
@else
A product has been updated in the system.
@endif

## Product Details

**Name:** {{ $product->name }}

**Description:** {{ $product->description ?? 'N/A' }}

**Price:** ${{ number_format($product->price, 2) }}

**Category:** {{ $product->category->name ?? 'N/A' }}

**Stock:** {{ $product->stock }}

@if($product->image)
**Image:** [View Image]({{ url($product->image) }})
@endif

**Created At:** {{ $product->created_at->format('F j, Y g:i A') }}

**Updated At:** {{ $product->updated_at->format('F j, Y g:i A') }}

<x-mail::button :url="url('/api/v1/products/' . $product->id)">
View Product
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
