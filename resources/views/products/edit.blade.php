<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Modifier le Produit: {{ $product->name }}</title>
    <style>
        /* Styles de base */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7f9;
            color: #333;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 25px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }

        /* Conteneur du formulaire */
        form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        /* Conteneur pour chaque champ/label */
        .form-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #34495e;
        }

        /* Champs de saisie */
        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; 
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            border-color: #3498db;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Bouton de soumission */
        button[type="submit"] {
            background-color: #3498db;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            width: 100%;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #2980b9;
        }

        /* Affichage des erreurs */
        .error-container {
            background-color: #fcebeb;
            border: 1px solid #f5aca6;
            color: #cc0033;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .error-container ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        /* Image actuelle */
        .current-image-group {
            display: flex;
            align-items: center;
            gap: 15px; /* Espace entre le texte et l'image */
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #eee;
            border-radius: 4px;
        }
        
        .current-image-group img {
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        /* Lien de retour */
        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
            padding: 8px 15px;
            border: 1px solid #3498db;
            border-radius: 4px;
            transition: all 0.3s;
            margin-right: -950px;
            margin-bottom: 25px;
        }

        .back-link:hover {
            background-color: #3498db;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Modifier le Produit: {{ $product->name }}</h1>

    @if ($errors->any())
        <div class="error-container">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <a href="{{ route('products.index') }}" class="back-link">Retour à la liste</a>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') 
        
        <div class="form-group">
            <label for="name">Nom:</label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
        </div>
        
        <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
        </div>
        
        <div class="form-group">
            <label for="price">Prix:</label>
            <input type="number" id="price" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
        </div>
        
        <div class="form-group">
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required>
        </div>
        
        <div class="form-group">
            <label>Image actuelle:</label>
            <div class="current-image-group">
                @if ($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="Image actuelle du produit" style="width: 100px; height: 100px; object-fit: cover;">
                @else
                    <p>Pas d'image actuelle.</p>
                @endif
            </div>
        </div>
        
        <div class="form-group">
            <label for="image">Nouvelle Image (optionnel):</label>
            <input type="file" id="image" name="image">
        </div>

        <button type="submit">Mettre à jour le Produit</button>
    </form>
    
</body>
</html>