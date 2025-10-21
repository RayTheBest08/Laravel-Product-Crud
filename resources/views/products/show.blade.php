<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Détails du Produit: {{ $product->name }}</title>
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
            margin-bottom: 30px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            text-align: center;
        }

        /* Conteneur des détails du produit */
        .product-details-card {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 700px;
        }

        /* Section Image et Infos */
        .header-section {
            display: flex;
            gap: 30px;
            margin-bottom: 25px;
            align-items: flex-start;
        }
        
        .product-image {
            flex-shrink: 0; /* Empêche l'image de rétrécir */
        }
        
        .product-image img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            border: 3px solid #eee;
        }
        
        .info-group {
            flex-grow: 1;
        }

        /* Détails des champs */
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #ecf0f1;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: bold;
            color: #34495e;
        }

        .detail-value {
            color: #555;
            text-align: right;
        }
        
        /* Description */
        .description-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        
        .description-section p {
            line-height: 1.6;
            color: #555;
            white-space: pre-wrap; /* Préserve les retours à la ligne dans la description */
        }

        /* Actions (Boutons) */
        .actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .action-button {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
            text-align: center;
        }

        .edit-button {
            background-color: #3498db;
            color: white;
        }

        .edit-button:hover {
            background-color: #2980b9;
        }

        .back-button {
            background-color: #bdc3c7;
            color: #34495e;
        }
        
        .back-button:hover {
            background-color: #95a5a6;
        }

        /* Formulaire de suppression */
        .delete-form {
            display: inline-block;
        }

        .delete-button {
            background-color: #e74c3c;
            color: white;
            border: none;
            cursor: pointer;
        }

        .delete-button:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <h1>Détails du Produit</h1>

    <div class="product-details-card">
        
        <div class="header-section">
            <div class="product-image">
                @if ($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="Image du produit">
                @else
                    <img src="https://via.placeholder.com/200?text=Pas+d'image" alt="Pas d'image">
                @endif
            </div>
            
            <div class="info-group">
                <h2>{{ $product->name }}</h2>
                
                <div class="detail-row">
                    <span class="detail-label">Prix:</span>
                    <span class="detail-value">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Stock:</span>
                    <span class="detail-value">{{ $product->stock }} unités</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">ID du Produit:</span>
                    <span class="detail-value">{{ $product->id }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Créé le:</span>
                    <span class="detail-value">{{ $product->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="description-section">
            <span class="detail-label">Description:</span>
            <p>{{ $product->description ?? 'Aucune description fournie.' }}</p>
        </div>

        <div class="actions">
            <a href="{{ route('products.edit', $product->id) }}" class="action-button edit-button">Modifier</a>
            
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-button delete-button">Supprimer</button>
            </form>
            
            <a href="{{ route('products.index') }}" class="action-button back-button">Retour à la liste</a>
        </div>
    </div>
</body>
</html>