<!DOCTYPE html>
<html>
<head>
    <title>Catalogue des Produits</title>
    <style>

    .index{
        text-align: center;

    }
   .add{
    display: flex;
    justify-content: end;
   
   }

    .add-button {
     
        display: inline-block; 
        background-color: #2ecc71; 
        color: white; 
        padding: 12px 25px;
        border-radius: 6px; 
        text-decoration: none; 
        font-weight: bold; 
        font-size: 16px; 
      
        transition: background-color 0.3s ease, transform 0.1s ease;
        
        
        margin: 20px ; 
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

   
    .add-button:hover {
        background-color: #27ae60; 
        box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15); 
    }
    
   
    .add-button:active {
        transform: translateY(1px); 
    }
        .product-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px; 
            justify-content: center;
        }
        .product-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            width: 300px; 
            padding: 15px;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
        }
        .product-card img {
            width: 100%;
            height: auto;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        .product-price {
            font-size: 1.5em;
            color: green;
            font-weight: bold;
            margin-top: 10px;
        }
        .product-description {
            color: #666;
            font-size: 0.9em;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-box-orient: vertical;
        }
        .actions a, .actions button {
            margin-right: 5px;
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid blue;
            background-color: lightblue;
            color: black;
            border-radius: 3px;
        }
    </style>
</head>
<body class="index">
    <h1>Notre Catalogue de Produits</h1>
<div class="add"> 
    <a href="{{ route('products.create') }}" class="add-button">
     Ajouter un nouveau produit
</a></div>

    @if ($message = Session::get('success'))
        <p style="color: green; text-align: center;">{{ $message }}</p>
    @endif

    <div class="product-grid">
        @foreach ($products as $product)
            <div class="product-card">
                <img src="{{ $product->image_path ? asset('storage/' . $product->image_path) : asset('images/default.png') }}" 
                     alt="{{ $product->name }}" 
                     style="height: 200px; object-fit: cover;">
                
                <h2>{{ $product->name }}</h2>

                <p class="product-price">{{ number_format($product->price, 2, ',', ' ') }} FCFA</p>
                
                <p class="product-description">
                    {{ $product->description ?? 'Pas de description fournie.' }}
                </p>

                <div class="actions" style="margin-top: 15px;">
                    <a href="{{ route('products.show', $product->id) }}">Détails</a>
                    <a href="{{ route('products.edit', $product->id) }}">Éditer</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer {{ $product->name }} ?')" style="border: 1px solid red; background-color: pink; cursor:pointer;">Supprimer</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>