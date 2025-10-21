<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Ajouter un Produit</title>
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
            border-bottom: 2px solid #2ecc71; /* Couleur verte pour l'ajout */
            padding-bottom: 10px;
        }

        /* Conteneur du formulaire */
        form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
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
        textarea {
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
            border-color: #2ecc71; /* Vert au focus */
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Style spécifique pour le champ file */
        input[type="file"] {
            padding: 8px 0; /* Ajustement du padding pour les fichiers */
        }


        /* Bouton de soumission */
        button[type="submit"] {
            background-color: #2ecc71; /* Vert pour l'action "Ajouter/Enregistrer" */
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
            background-color: #27ae60;
        }

        /* Affichage des erreurs */
        .error-container {
            background-color: #fcebeb;
            border: 1px solid #f5aca6;
            color: #cc0033;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            width: 100%;
            max-width: 500px;
        }

        .error-container ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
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
            margin-left: -950px;
        }

        .back-link:hover {
            background-color: #3498db;
            color: white;
        }
    </style>
</head>
<body>

      <a href="{{ route('products.index') }}" class="back-link">Retour à la liste</a>

    <h1>Ajouter un Produit</h1>

    @if ($errors->any())
        <div class="error-container">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Nom:</label>
            {{-- Utiliser old() pour conserver les valeurs après une erreur de validation --}}
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="price">Prix:</label>
            <input type="number" id="price" step="0.01" name="price" value="{{ old('price') }}" required>
        </div>

        <div class="form-group">
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" value="{{ old('stock') }}" required>
        </div>

        <div class="form-group">
            <label for="image">Image (optionnel):</label>
            <input type="file" id="image" name="image">
        </div>
        
        <button type="submit">Enregistrer le Produit</button>

    </form>
    
   
</body>
</html>