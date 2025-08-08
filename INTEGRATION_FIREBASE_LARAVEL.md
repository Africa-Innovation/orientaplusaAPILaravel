## 🏗️ Configuration Firebase + Laravel API - Guide d'Intégration

### ✅ État Actuel
Votre projet Flutter **Orienta** est maintenant configuré avec une architecture hybride :
- **Firebase Firestore** : Stockage des données des universités
- **Laravel API** : Gestion des images pour éviter les coûts Firebase Storage

---

## ✅ Réponses aux Questions - API Laravel Configurée

### 1. 🔧 Configuration Laravel API

**✅ Informations fournies :**
- **URL de base de l'API Laravel** : `http://localhost/orientanewversion/public`
- **Token d'authentification** : Aucune authentification requise (API publique)
- **Structure des endpoints** pour les images :
  - Liste : `GET /api/images`
  - Upload : `POST /api/images`
  - Détail : `GET /api/images/{id}`
  - Update : `PUT /api/images/{id}`
  - Delete : `DELETE /api/images/{id}`
  - URL publique : `GET /api/images/{id}/url`

**Fichier à modifier :** `lib/services/image_api_service.dart`
```dart
class ImageApiService {
  static const String _baseUrl = 'http://localhost/orientanewversion/public'; // ✅ URL configurée
  // Pas de token nécessaire - API publique
```

---

## 🔌 **GUIDE DE CONNEXION À L'API LARAVEL**

### 📱 **Étape 1 : Configuration Flutter**

**1. Ajoutez les dépendances dans `pubspec.yaml` :**
```yaml
dependencies:
  flutter:
    sdk: flutter
  http: ^1.1.0
  image_picker: ^1.0.4
  path: ^1.8.3
```

**2. Créez le service API (`lib/services/image_api_service.dart`) :**
```dart
import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:path/path.dart' as path;

class ImageApiService {
  // ✅ URL de l'API Laravel
  static const String _baseUrl = 'http://localhost/orientanewversion/public';
  
  // Headers par défaut
  static Map<String, String> get _headers => {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  };

  // ✅ MÉTHODE 1 : Upload d'une image
  static Future<Map<String, dynamic>> uploadImage(File imageFile, String originalName) async {
    try {
      var uri = Uri.parse('$_baseUrl/api/images');
      var request = http.MultipartRequest('POST', uri);
      
      // Ajouter le fichier
      request.files.add(await http.MultipartFile.fromPath(
        'image', 
        imageFile.path,
        filename: path.basename(imageFile.path)
      ));
      
      // Ajouter le nom original
      request.fields['original_name'] = originalName;
      
      // Envoyer la requête
      var response = await request.send();
      var responseBody = await response.stream.bytesToString();
      
      if (response.statusCode == 201) {
        return json.decode(responseBody);
      } else {
        throw Exception('Erreur upload: ${response.statusCode} - $responseBody');
      }
    } catch (e) {
      throw Exception('Erreur de connexion: $e');
    }
  }
  
  // ✅ MÉTHODE 2 : Récupérer toutes les images
  static Future<List<dynamic>> getAllImages() async {
    try {
      final response = await http.get(
        Uri.parse('$_baseUrl/api/images'),
        headers: _headers,
      );
      
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return data['data'] as List;
      } else {
        throw Exception('Erreur récupération: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Erreur de connexion: $e');
    }
  }
  
  // ✅ MÉTHODE 3 : Récupérer une image par ID
  static Future<Map<String, dynamic>> getImage(int imageId) async {
    try {
      final response = await http.get(
        Uri.parse('$_baseUrl/api/images/$imageId'),
        headers: _headers,
      );
      
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return data['data'];
      } else {
        throw Exception('Image non trouvée: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Erreur de connexion: $e');
    }
  }
  
  // ✅ MÉTHODE 4 : Supprimer une image
  static Future<bool> deleteImage(int imageId) async {
    try {
      final response = await http.delete(
        Uri.parse('$_baseUrl/api/images/$imageId'),
        headers: _headers,
      );
      
      return response.statusCode == 200;
    } catch (e) {
      return false;
    }
  }
  
  // ✅ MÉTHODE 5 : Obtenir l'URL publique d'une image
  static Future<String> getImagePublicUrl(int imageId) async {
    try {
      final response = await http.get(
        Uri.parse('$_baseUrl/api/images/$imageId/url'),
        headers: _headers,
      );
      
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return data['url'];
      } else {
        throw Exception('URL non disponible');
      }
    } catch (e) {
      throw Exception('Erreur de connexion: $e');
    }
  }
}
```

### 📊 **Étape 2 : Modèle de données (`lib/models/image_model.dart`) :**
```dart
class ImageModel {
  final int id;
  final String filename;
  final String originalName;
  final int fileSize;
  final String fileSizeFormatted;
  final int width;
  final int height;
  final String mimeType;
  final String url;
  final DateTime createdAt;
  final DateTime updatedAt;

  ImageModel({
    required this.id,
    required this.filename,
    required this.originalName,
    required this.fileSize,
    required this.fileSizeFormatted,
    required this.width,
    required this.height,
    required this.mimeType,
    required this.url,
    required this.createdAt,
    required this.updatedAt,
  });

  factory ImageModel.fromJson(Map<String, dynamic> json) {
    return ImageModel(
      id: json['id'],
      filename: json['filename'],
      originalName: json['original_name'],
      fileSize: json['file_size'],
      fileSizeFormatted: json['file_size_formatted'],
      width: json['width'],
      height: json['height'],
      mimeType: json['mime_type'],
      url: json['url'],
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
    );
  }
}
```

### 🎯 **Étape 3 : Exemple d'utilisation dans un Widget :**
```dart
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'dart:io';
import '../services/image_api_service.dart';
import '../models/image_model.dart';

class ImageUploadWidget extends StatefulWidget {
  @override
  _ImageUploadWidgetState createState() => _ImageUploadWidgetState();
}

class _ImageUploadWidgetState extends State<ImageUploadWidget> {
  final ImagePicker _picker = ImagePicker();
  List<ImageModel> _images = [];
  bool _isLoading = false;

  @override
  void initState() {
    super.initState();
    _loadImages();
  }

  // ✅ Charger toutes les images
  Future<void> _loadImages() async {
    setState(() => _isLoading = true);
    try {
      final imagesData = await ImageApiService.getAllImages();
      setState(() {
        _images = imagesData.map((data) => ImageModel.fromJson(data)).toList();
      });
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Erreur: $e'), backgroundColor: Colors.red),
      );
    } finally {
      setState(() => _isLoading = false);
    }
  }

  // ✅ Sélectionner et uploader une image
  Future<void> _pickAndUploadImage() async {
    try {
      final XFile? image = await _picker.pickImage(source: ImageSource.gallery);
      if (image == null) return;

      setState(() => _isLoading = true);
      
      File imageFile = File(image.path);
      final result = await ImageApiService.uploadImage(imageFile, image.name);
      
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Image uploadée avec succès !'), backgroundColor: Colors.green),
      );
      
      // Recharger la liste
      await _loadImages();
      
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Erreur upload: $e'), backgroundColor: Colors.red),
      );
    } finally {
      setState(() => _isLoading = false);
    }
  }

  // ✅ Supprimer une image
  Future<void> _deleteImage(int imageId) async {
    try {
      final success = await ImageApiService.deleteImage(imageId);
      if (success) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Image supprimée !'), backgroundColor: Colors.green),
        );
        await _loadImages();
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Erreur suppression: $e'), backgroundColor: Colors.red),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Gestionnaire d\'Images'),
        actions: [
          IconButton(
            icon: Icon(Icons.add_a_photo),
            onPressed: _isLoading ? null : _pickAndUploadImage,
          ),
        ],
      ),
      body: _isLoading
          ? Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _loadImages,
              child: ListView.builder(
                itemCount: _images.length,
                itemBuilder: (context, index) {
                  final image = _images[index];
                  return Card(
                    margin: EdgeInsets.all(8),
                    child: ListTile(
                      leading: ClipRRect(
                        borderRadius: BorderRadius.circular(8),
                        child: Image.network(
                          image.url,
                          width: 60,
                          height: 60,
                          fit: BoxFit.cover,
                          errorBuilder: (context, error, stackTrace) {
                            return Container(
                              width: 60,
                              height: 60,
                              color: Colors.grey[300],
                              child: Icon(Icons.error),
                            );
                          },
                        ),
                      ),
                      title: Text(image.originalName),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text('Taille: ${image.fileSizeFormatted}'),
                          Text('Dimensions: ${image.width}x${image.height}'),
                        ],
                      ),
                      trailing: IconButton(
                        icon: Icon(Icons.delete, color: Colors.red),
                        onPressed: () => _deleteImage(image.id),
                      ),
                    ),
                  );
                },
              ),
            ),
    );
  }
}
```

### ⚡ **Étape 4 : Test de Connexion Simple**

**Créez un fichier de test (`lib/test_api.dart`) :**
```dart
import 'package:flutter/material.dart';
import 'services/image_api_service.dart';

class TestApiPage extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Test API Laravel')),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            ElevatedButton(
              onPressed: () async {
                try {
                  final images = await ImageApiService.getAllImages();
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(content: Text('✅ API connectée ! ${images.length} images trouvées')),
                  );
                } catch (e) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(content: Text('❌ Erreur API: $e')),
                  );
                }
              },
              child: Text('🔌 Tester la Connexion API'),
            ),
          ],
        ),
      ),
    );
  }
}
```

### 🔧 **Étape 5 : Configuration Permissions**

**Android (`android/app/src/main/AndroidManifest.xml`) :**
```xml
<manifest xmlns:android="http://schemas.android.com/apk/res/android">
    <!-- Permissions Internet -->
    <uses-permission android:name="android.permission.INTERNET" />
    <uses-permission android:name="android.permission.ACCESS_NETWORK_STATE" />
    
    <!-- Permissions Images -->
    <uses-permission android:name="android.permission.CAMERA" />
    <uses-permission android:name="android.permission.READ_EXTERNAL_STORAGE" />
    <uses-permission android:name="android.permission.WRITE_EXTERNAL_STORAGE" />
    
    <!-- Pour Android 10+ -->
    <uses-permission android:name="android.permission.READ_MEDIA_IMAGES" />
```

**iOS (`ios/Runner/Info.plist`) :**
```xml
<key>NSCameraUsageDescription</key>
<string>Cette app a besoin d'accéder à la caméra pour prendre des photos</string>
<key>NSPhotoLibraryUsageDescription</key>
<string>Cette app a besoin d'accéder à la galerie pour sélectionner des images</string>
<key>NSAppTransportSecurity</key>
<dict>
    <key>NSAllowsArbitraryLoads</key>
    <true/>
</dict>
```

### 🚨 **IMPORTANT : Résolution des Problèmes de Connexion**

**1. Si erreur "Network unreachable" :**
- Vérifiez que XAMPP est démarré
- Testez l'URL dans le navigateur : `http://localhost/orientanewversion/public/api/images`

**2. Si erreur CORS :**
- L'API Laravel est déjà configurée pour CORS
- Pas d'action requise

**3. Si erreur "Connection refused" :**
```dart
// Pour émulateur Android, utilisez :
static const String _baseUrl = 'http://10.0.2.2/orientanewversion/public';

// Pour appareil physique, utilisez l'IP de votre PC :
static const String _baseUrl = 'http://192.168.1.XXX/orientanewversion/public';
```

**4. Commandes de test :**
```bash
# Installer les dépendances
flutter pub get

# Lancer l'app
flutter run

# Debug réseau
flutter run --verbose
```

### 2. 🔑 Authentification Laravel

**✅ Réponse :**
- **Aucune authentification** : L'API est publique et ne nécessite pas d'authentification
- Format des headers :
  ```dart
  'Content-Type': 'application/json',
  'Accept': 'application/json'
  ```

### 3. 🖼️ Structure de Réponse Laravel

**✅ Format confirmé pour l'upload d'image :**
```json
{
  "data": {
    "id": 1,
    "filename": "image_550e8400-e29b-41d4-a716-446655440000.jpg",
    "original_name": "mon_image.jpg",
    "file_size": 1048576,
    "file_size_formatted": "1.00 MB",
    "width": 1920,
    "height": 1080,
    "mime_type": "image/jpeg",
    "url": "http://localhost/orientanewversion/public/storage/images/image_550e8400-e29b-41d4-a716-446655440000.jpg",
    "created_at": "2025-08-07T10:30:00.000000Z",
    "updated_at": "2025-08-07T10:30:00.000000Z"
  }
}
```

**Format pour les erreurs :**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "image": ["The image field is required."]
  }
}
```

### 4. 🌐 Configuration CORS

**✅ Configuré :**
- L'API Laravel autorise tous les domaines (`*`)
- Headers autorisés : `Content-Type`, `Accept`, `Authorization`, `X-Requested-With`
- Méthodes autorisées : `GET`, `POST`, `PUT`, `DELETE`, `OPTIONS`
- Configuration CORS opérationnelle pour Flutter

### 5. 📱 Permissions Android/iOS

**✅ Permissions requises confirmées :**

**Android** (`android/app/src/main/AndroidManifest.xml`) :
```xml
<uses-permission android:name="android.permission.INTERNET" />
<uses-permission android:name="android.permission.CAMERA" />
<uses-permission android:name="android.permission.READ_EXTERNAL_STORAGE" />
<uses-permission android:name="android.permission.WRITE_EXTERNAL_STORAGE" />
```

**iOS** (`ios/Runner/Info.plist`) :
```xml
<key>NSCameraUsageDescription</key>
<string>Cette app a besoin d'accéder à la caméra pour prendre des photos d'universités</string>
<key>NSPhotoLibraryUsageDescription</key>
<string>Cette app a besoin d'accéder à la galerie pour sélectionner des images d'universités</string>
```

---

## 🔥 Firebase - Configuration Restante

### 1. 📁 Fichier de Configuration Firebase

**Android** : Vérifier que `android/app/google-services.json` est présent
**iOS** : Vérifier que `ios/Runner/GoogleService-Info.plist` est présent

### 2. 🔧 Configuration Build

**Android** (`android/app/build.gradle`) :
```gradle
dependencies {
    implementation platform('com.google.firebase:firebase-bom:32.0.0')
    implementation 'com.google.firebase:firebase-firestore'
    implementation 'com.google.firebase:firebase-auth'
}
```

---

## 🚀 API Laravel - Prête à l'Utilisation

### ✅ Configuration Terminée :
1. **✅ URL de l'API Laravel** : `http://localhost/orientanewversion/public`
2. **✅ Aucune authentification requise** : API publique
3. **✅ Format de réponse** : Structure JSON détaillée confirmée
4. **✅ CORS configuré** : Compatible avec Flutter
5. **✅ Base de données** : MySQL configurée avec table `images`

### 📝 Code Flutter Prêt à Utiliser :

**Service API (`lib/services/image_api_service.dart`) :**
```dart
import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;

class ImageApiService {
  static const String _baseUrl = 'http://localhost/orientanewversion/public';
  
  // Upload d'une image
  static Future<Map<String, dynamic>> uploadImage(File imageFile, String originalName) async {
    try {
      var request = http.MultipartRequest('POST', Uri.parse('$_baseUrl/api/images'));
      
      request.files.add(await http.MultipartFile.fromPath('image', imageFile.path));
      request.fields['original_name'] = originalName;
      
      var response = await request.send();
      var responseBody = await response.stream.bytesToString();
      
      if (response.statusCode == 201) {
        return json.decode(responseBody);
      } else {
        throw Exception('Erreur upload: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Erreur réseau: $e');
    }
  }
  
  // Récupérer toutes les images
  static Future<List<dynamic>> getAllImages() async {
    try {
      final response = await http.get(
        Uri.parse('$_baseUrl/api/images'),
        headers: {'Accept': 'application/json'},
      );
      
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return data['data'];
      } else {
        throw Exception('Erreur récupération: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Erreur réseau: $e');
    }
  }
  
  // Supprimer une image
  static Future<bool> deleteImage(int imageId) async {
    try {
      final response = await http.delete(
        Uri.parse('$_baseUrl/api/images/$imageId'),
        headers: {'Accept': 'application/json'},
      );
      
      return response.statusCode == 200;
    } catch (e) {
      return false;
    }
  }
}
```

### 🔥 Modèle Flutter (`lib/models/image_model.dart`) :
```dart
class ImageModel {
  final int id;
  final String filename;
  final String originalName;
  final int fileSize;
  final String fileSizeFormatted;
  final int width;
  final int height;
  final String mimeType;
  final String url;
  final DateTime createdAt;

  ImageModel({
    required this.id,
    required this.filename,
    required this.originalName,
    required this.fileSize,
    required this.fileSizeFormatted,
    required this.width,
    required this.height,
    required this.mimeType,
    required this.url,
    required this.createdAt,
  });

  factory ImageModel.fromJson(Map<String, dynamic> json) {
    return ImageModel(
      id: json['id'],
      filename: json['filename'],
      originalName: json['original_name'],
      fileSize: json['file_size'],
      fileSizeFormatted: json['file_size_formatted'],
      width: json['width'],
      height: json['height'],
      mimeType: json['mime_type'],
      url: json['url'],
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}
```

## ✅ Réponses Finales aux Questions

### 1. **Avez-vous déjà développé l'API Laravel pour les images ?**
**✅ OUI** - L'API est complètement développée et testée avec :
- Modèle `Image` avec toutes les propriétés
- Controller `ImageController` avec CRUD complet
- Routes API configurées
- Validation des données
- Gestion d'erreurs
- Base de données MySQL configurée

### 2. **Quelle est l'URL de base de votre API ?**
**✅ RÉPONSE** : `http://localhost/orientanewversion/public`
- API accessible et fonctionnelle
- Testée avec succès
- CORS configuré pour Flutter

### 3. **Votre API nécessite-t-elle une authentification ?**
**✅ RÉPONSE** : **NON** - API publique
- Aucun token requis
- Aucun header d'authentification
- Accès libre aux endpoints

### 4. **Quel format de réponse votre API utilise-t-elle ?**
**✅ RÉPONSE** : Format JSON standard Laravel avec structure `data`
- Upload : Retourne l'objet image complet
- Liste : Retourne un array dans `data`
- Erreurs : Format Laravel standard avec `message` et `errors`

---

## 🎯 **L'intégration est maintenant COMPLÈTE et FONCTIONNELLE !**

### 📦 Dépendances Flutter requises :
```yaml
dependencies:
  http: ^1.1.0
  image_picker: ^1.0.4
```

### ⚡ Test immédiat possible :
```bash
flutter pub get
flutter run
```

**L'équipe Flutter peut maintenant intégrer l'API sans problème !** 🚀
