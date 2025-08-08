# API CRUD pour Images - OrientaSuccess

Cette API permet de gérer des images avec des opérations CRUD complètes.

## Configuration

### Base de données
- Base de données : MySQL
- Nom de la base : `orientasuccess`
- La table `images` est créée automatiquement avec les migrations

### Stockage
- Les images sont stockées dans `storage/app/public/images/`
- Accès public via le lien symbolique `/storage/images/`

## Endpoints de l'API

Base URL: `http://localhost:8000/api/v1`

### 1. Lister toutes les images
```
GET /api/v1/images
```

**Réponse:**
```json
{
    "success": true,
    "message": "Images récupérées avec succès",
    "data": [
        {
            "id": 1,
            "filename": "uuid-generated-name.jpg",
            "original_name": "mon_image.jpg",
            "path": "images/uuid-generated-name.jpg",
            "url": "http://localhost:8000/storage/images/uuid-generated-name.jpg",
            "mime_type": "image/jpeg",
            "size": 1048576,
            "formatted_size": "1 MB",
            "width": 1920,
            "height": 1080,
            "alt_text": "Description de l'image",
            "created_at": "2025-08-05T20:30:00.000000Z",
            "updated_at": "2025-08-05T20:30:00.000000Z"
        }
    ]
}
```

### 2. Uploader une nouvelle image
```
POST /api/v1/images
Content-Type: multipart/form-data
```

**Paramètres:**
- `image` (required): Fichier image (jpeg, png, jpg, gif, svg, webp, bmp, tiff)
- `alt_text` (optional): Texte alternatif pour l'image

**Exemple avec curl:**
```bash
curl -X POST http://localhost:8000/api/v1/images \
  -F "image=@/path/to/your/image.jpg" \
  -F "alt_text=Description de mon image"
```

**Réponse:**
```json
{
    "success": true,
    "message": "Image uploadée avec succès",
    "data": {
        "id": 1,
        "filename": "uuid-generated-name.jpg",
        "original_name": "image.jpg",
        "path": "images/uuid-generated-name.jpg",
        "url": "http://localhost:8000/storage/images/uuid-generated-name.jpg",
        "mime_type": "image/jpeg",
        "size": 1048576,
        "formatted_size": "1 MB",
        "width": 1920,
        "height": 1080,
        "alt_text": "Description de mon image",
        "created_at": "2025-08-05T20:30:00.000000Z",
        "updated_at": "2025-08-05T20:30:00.000000Z"
    }
}
```

### 3. Récupérer une image spécifique
```
GET /api/v1/images/{id}
```

**Exemple:**
```bash
curl http://localhost:8000/api/v1/images/1
```

### 4. Mettre à jour une image (texte alternatif uniquement)
```
PUT /api/v1/images/{id}
Content-Type: application/json
```

**Paramètres:**
- `alt_text` (optional): Nouveau texte alternatif

**Exemple:**
```bash
curl -X PUT http://localhost:8000/api/v1/images/1 \
  -H "Content-Type: application/json" \
  -d '{"alt_text": "Nouveau texte alternatif"}'
```

### 5. Supprimer une image
```
DELETE /api/v1/images/{id}
```

**Exemple:**
```bash
curl -X DELETE http://localhost:8000/api/v1/images/1
```

**Réponse:**
```json
{
    "success": true,
    "message": "Image supprimée avec succès"
}
```

### 6. Obtenir l'URL publique d'une image
```
GET /api/v1/images/{id}/url
```

**Exemple:**
```bash
curl http://localhost:8000/api/v1/images/1/url
```

**Réponse:**
```json
{
    "success": true,
    "message": "URL de l'image récupérée avec succès",
    "data": {
        "id": 1,
        "url": "http://localhost:8000/storage/images/uuid-generated-name.jpg",
        "filename": "uuid-generated-name.jpg",
        "original_name": "image.jpg"
    }
}
```

## Contraintes et Validations

### Upload d'images
- **Formats acceptés:** jpeg, png, jpg, gif, svg, webp, bmp, tiff
- **Taille maximale:** 10 MB
- **Texte alternatif:** Maximum 255 caractères

### Réponses d'erreur

**Erreur de validation (422):**
```json
{
    "success": false,
    "message": "Erreur de validation",
    "errors": {
        "image": ["Une image est requise."]
    }
}
```

**Image non trouvée (404):**
```json
{
    "success": false,
    "message": "Image non trouvée"
}
```

**Erreur serveur (500):**
```json
{
    "success": false,
    "message": "Erreur lors de l'upload de l'image",
    "error": "Message d'erreur détaillé"
}
```

## Démarrage du serveur

Pour tester l'API localement :

```bash
# Démarrer le serveur Laravel
php artisan serve

# L'API sera disponible sur http://localhost:8000
```

## Fonctionnalités

✅ **Upload d'images** avec validation des formats et taille
✅ **Stockage sécurisé** avec noms de fichiers uniques (UUID)
✅ **Récupération des métadonnées** (dimensions, taille, type MIME)
✅ **API RESTful** complète (CRUD)
✅ **Réponses JSON** structurées et cohérentes
✅ **Gestion d'erreurs** complète
✅ **Validation des données** côté serveur
✅ **URLs publiques** pour accéder aux images
✅ **Suppression des fichiers** physiques lors de la suppression
✅ **Formatage automatique** de la taille des fichiers

## Structure de la base de données

Table `images`:
- `id` (Primary Key)
- `filename` (Nom du fichier généré)
- `original_name` (Nom original du fichier)
- `path` (Chemin de stockage)
- `mime_type` (Type MIME)
- `size` (Taille en bytes)
- `width` (Largeur en pixels)
- `height` (Hauteur en pixels)
- `alt_text` (Texte alternatif, nullable)
- `created_at` (Date de création)
- `updated_at` (Date de modification)
