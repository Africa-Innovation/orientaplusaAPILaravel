# 🚀 Guide Flutter - Connexion API Laravel Local

## 📋 Informations API

### 🔗 URL de Base
```
http://127.0.0.1:8000
```

### 🌐 Endpoints Disponibles
| Méthode | URL | Description |
|---------|-----|-------------|
| `GET` | `/api/images` | Liste toutes les images |
| `POST` | `/api/images` | Upload une nouvelle image |
| `GET` | `/api/images/{id}` | Détails d'une image |
| `PUT` | `/api/images/{id}` | Modifier une image |
| `DELETE` | `/api/images/{id}` | Supprimer une image |
| `GET` | `/api/images/{id}/url` | URL publique d'une image |

### 🔐 Authentification
- **Aucune authentification requise**
- API publique
- Pas de token nécessaire

---

## � **IMPORTANT : Démarrage du Serveur Laravel**

### 📋 **Prérequis obligatoires**
1. **XAMPP MySQL** doit être démarré
2. **Serveur Laravel** doit être lancé avec la commande suivante :

```bash
# Dans le dossier du projet Laravel
cd C:\xampp\htdocs\orientanewversion

# Démarrer le serveur Laravel
php artisan serve
```

**Résultat attendu :**
```
INFO  Server running on [http://127.0.0.1:8000].

Press Ctrl+C to stop the server
```

### ⚠️ **ATTENTION**
- **L'API ne fonctionnera PAS** si le serveur Laravel n'est pas démarré
- **Gardez le terminal ouvert** avec `php artisan serve` en cours d'exécution
- **L'URL correcte est** : `http://127.0.0.1:8000` (pas localhost/orientanewversion/public)

---

## �📱 Configuration Flutter

### 1. 📦 Dépendances (`pubspec.yaml`)
```yaml
dependencies:
  flutter:
    sdk: flutter
  http: ^1.1.0
  image_picker: ^1.0.4
  path: ^1.8.3

dev_dependencies:
  flutter_test:
    sdk: flutter
```

### 2. 🛠️ Service API (`lib/services/image_api_service.dart`)
```dart
import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:path/path.dart' as path;

class ImageApiService {
  // 🔗 URL de base de l'API Laravel
  static const String _baseUrl = 'http://127.0.0.1:8000';
  
  // 📄 Headers par défaut
  static Map<String, String> get _headers => {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  };

  // 📤 Upload d'une image
  static Future<Map<String, dynamic>> uploadImage(File imageFile, String originalName) async {
    try {
      print('🔄 Upload en cours vers: $_baseUrl/api/images');
      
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
      
      print('📡 Réponse HTTP: ${response.statusCode}');
      print('📋 Corps de réponse: $responseBody');
      
      if (response.statusCode == 201) {
        return json.decode(responseBody);
      } else {
        throw Exception('Erreur upload: ${response.statusCode} - $responseBody');
      }
    } catch (e) {
      print('❌ Erreur upload: $e');
      throw Exception('Erreur de connexion: $e');
    }
  }
  
  // 📥 Récupérer toutes les images
  static Future<List<dynamic>> getAllImages() async {
    try {
      print('🔄 Récupération des images depuis: $_baseUrl/api/images');
      
      final response = await http.get(
        Uri.parse('$_baseUrl/api/images'),
        headers: _headers,
      );
      
      print('📡 Réponse HTTP: ${response.statusCode}');
      print('📋 Corps de réponse: ${response.body}');
      
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return data['data'] as List;
      } else {
        throw Exception('Erreur récupération: ${response.statusCode}');
      }
    } catch (e) {
      print('❌ Erreur récupération: $e');
      throw Exception('Erreur de connexion: $e');
    }
  }
  
  // 🔍 Récupérer une image par ID
  static Future<Map<String, dynamic>> getImage(int imageId) async {
    try {
      print('🔄 Récupération image ID $imageId');
      
      final response = await http.get(
        Uri.parse('$_baseUrl/api/images/$imageId'),
        headers: _headers,
      );
      
      print('📡 Réponse HTTP: ${response.statusCode}');
      
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return data['data'];
      } else {
        throw Exception('Image non trouvée: ${response.statusCode}');
      }
    } catch (e) {
      print('❌ Erreur récupération image: $e');
      throw Exception('Erreur de connexion: $e');
    }
  }
  
  // 🗑️ Supprimer une image
  static Future<bool> deleteImage(int imageId) async {
    try {
      print('🔄 Suppression image ID $imageId');
      
      final response = await http.delete(
        Uri.parse('$_baseUrl/api/images/$imageId'),
        headers: _headers,
      );
      
      print('📡 Réponse HTTP: ${response.statusCode}');
      
      return response.statusCode == 200;
    } catch (e) {
      print('❌ Erreur suppression: $e');
      return false;
    }
  }
  
  // 🔗 Obtenir l'URL publique d'une image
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
  
  // 🔧 Test de connexion à l'API
  static Future<bool> testConnection() async {
    try {
      print('🔄 Test de connexion à l\'API...');
      
      final response = await http.get(
        Uri.parse('$_baseUrl/api/images'),
        headers: _headers,
      ).timeout(Duration(seconds: 10));
      
      print('📡 Test connexion - Statut: ${response.statusCode}');
      
      return response.statusCode == 200;
    } catch (e) {
      print('❌ Test connexion échoué: $e');
      return false;
    }
  }
}
```

### 3. 📊 Modèle de données (`lib/models/image_model.dart`)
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

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'filename': filename,
      'original_name': originalName,
      'file_size': fileSize,
      'file_size_formatted': fileSizeFormatted,
      'width': width,
      'height': height,
      'mime_type': mimeType,
      'url': url,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
    };
  }

  @override
  String toString() {
    return 'ImageModel(id: $id, originalName: $originalName, url: $url)';
  }
}
```

---

## 🧪 Page de Test API

### 📱 Widget de test complet (`lib/pages/test_api_page.dart`)
```dart
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'dart:io';
import '../services/image_api_service.dart';
import '../models/image_model.dart';

class TestApiPage extends StatefulWidget {
  @override
  _TestApiPageState createState() => _TestApiPageState();
}

class _TestApiPageState extends State<TestApiPage> {
  final ImagePicker _picker = ImagePicker();
  List<ImageModel> _images = [];
  bool _isLoading = false;
  bool _isConnected = false;
  String _statusMessage = 'Prêt à tester';

  @override
  void initState() {
    super.initState();
    _testConnection();
  }

  // 🔧 Test de connexion
  Future<void> _testConnection() async {
    setState(() {
      _isLoading = true;
      _statusMessage = 'Test de connexion...';
    });

    try {
      final isConnected = await ImageApiService.testConnection();
      setState(() {
        _isConnected = isConnected;
        _statusMessage = isConnected 
          ? '✅ API connectée avec succès!' 
          : '❌ Impossible de se connecter à l\'API';
      });

      if (isConnected) {
        await _loadImages();
      }
    } catch (e) {
      setState(() {
        _isConnected = false;
        _statusMessage = '❌ Erreur de connexion: $e';
      });
    } finally {
      setState(() => _isLoading = false);
    }
  }

  // 📥 Charger toutes les images
  Future<void> _loadImages() async {
    if (!_isConnected) return;

    setState(() {
      _isLoading = true;
      _statusMessage = 'Chargement des images...';
    });

    try {
      final imagesData = await ImageApiService.getAllImages();
      setState(() {
        _images = imagesData.map((data) => ImageModel.fromJson(data)).toList();
        _statusMessage = '✅ ${_images.length} image(s) chargée(s)';
      });
    } catch (e) {
      setState(() {
        _statusMessage = '❌ Erreur chargement: $e';
      });
      _showErrorSnackBar('Erreur lors du chargement: $e');
    } finally {
      setState(() => _isLoading = false);
    }
  }

  // 📤 Upload d'une image
  Future<void> _pickAndUploadImage() async {
    if (!_isConnected) {
      _showErrorSnackBar('API non connectée');
      return;
    }

    try {
      final XFile? image = await _picker.pickImage(
        source: ImageSource.gallery,
        maxWidth: 1920,
        maxHeight: 1080,
        imageQuality: 85,
      );
      
      if (image == null) return;

      setState(() {
        _isLoading = true;
        _statusMessage = 'Upload en cours...';
      });
      
      File imageFile = File(image.path);
      final result = await ImageApiService.uploadImage(imageFile, image.name);
      
      setState(() {
        _statusMessage = '✅ Image uploadée avec succès!';
      });
      
      _showSuccessSnackBar('Image uploadée: ${result['data']['original_name']}');
      
      // Recharger la liste
      await _loadImages();
      
    } catch (e) {
      setState(() {
        _statusMessage = '❌ Erreur upload: $e';
      });
      _showErrorSnackBar('Erreur upload: $e');
    } finally {
      setState(() => _isLoading = false);
    }
  }

  // 🗑️ Supprimer une image
  Future<void> _deleteImage(ImageModel image) async {
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: Text('Confirmer la suppression'),
        content: Text('Voulez-vous supprimer "${image.originalName}" ?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(context).pop(false),
            child: Text('Annuler'),
          ),
          TextButton(
            onPressed: () => Navigator.of(context).pop(true),
            child: Text('Supprimer', style: TextStyle(color: Colors.red)),
          ),
        ],
      ),
    );

    if (confirmed != true) return;

    try {
      setState(() {
        _isLoading = true;
        _statusMessage = 'Suppression en cours...';
      });

      final success = await ImageApiService.deleteImage(image.id);
      if (success) {
        setState(() {
          _statusMessage = '✅ Image supprimée';
        });
        _showSuccessSnackBar('Image "${image.originalName}" supprimée');
        await _loadImages();
      } else {
        throw Exception('Échec de la suppression');
      }
    } catch (e) {
      setState(() {
        _statusMessage = '❌ Erreur suppression: $e';
      });
      _showErrorSnackBar('Erreur suppression: $e');
    } finally {
      setState(() => _isLoading = false);
    }
  }

  void _showSuccessSnackBar(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: Colors.green,
        duration: Duration(seconds: 3),
      ),
    );
  }

  void _showErrorSnackBar(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: Colors.red,
        duration: Duration(seconds: 5),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('🧪 Test API Laravel'),
        backgroundColor: _isConnected ? Colors.green : Colors.red,
        foregroundColor: Colors.white,
        actions: [
          IconButton(
            icon: Icon(Icons.refresh),
            onPressed: _isLoading ? null : _testConnection,
            tooltip: 'Reconnecter',
          ),
        ],
      ),
      body: Column(
        children: [
          // Status bar
          Container(
            width: double.infinity,
            padding: EdgeInsets.all(16),
            color: _isConnected ? Colors.green.shade50 : Colors.red.shade50,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Status API',
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                  ),
                ),
                SizedBox(height: 4),
                Text(
                  _statusMessage,
                  style: TextStyle(
                    color: _isConnected ? Colors.green.shade800 : Colors.red.shade800,
                  ),
                ),
                SizedBox(height: 8),
                Text(
                  'URL: http://127.0.0.1:8000',
                  style: TextStyle(
                    fontSize: 12,
                    color: Colors.grey.shade600,
                  ),
                ),
              ],
            ),
          ),
          
          // Actions
          Padding(
            padding: EdgeInsets.all(16),
            child: Row(
              children: [
                Expanded(
                  child: ElevatedButton.icon(
                    onPressed: _isLoading || !_isConnected ? null : _pickAndUploadImage,
                    icon: Icon(Icons.add_a_photo),
                    label: Text('📤 Upload Image'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.blue,
                      foregroundColor: Colors.white,
                    ),
                  ),
                ),
                SizedBox(width: 16),
                Expanded(
                  child: ElevatedButton.icon(
                    onPressed: _isLoading ? null : _loadImages,
                    icon: Icon(Icons.refresh),
                    label: Text('📥 Recharger'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.orange,
                      foregroundColor: Colors.white,
                    ),
                  ),
                ),
              ],
            ),
          ),
          
          // Loading indicator
          if (_isLoading)
            Padding(
              padding: EdgeInsets.all(16),
              child: CircularProgressIndicator(),
            ),
          
          // Images list
          Expanded(
            child: _images.isEmpty
                ? Center(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Icon(
                          Icons.image_not_supported,
                          size: 64,
                          color: Colors.grey,
                        ),
                        SizedBox(height: 16),
                        Text(
                          _isConnected ? 'Aucune image trouvée' : 'Connectez-vous d\'abord à l\'API',
                          style: TextStyle(
                            fontSize: 16,
                            color: Colors.grey,
                          ),
                        ),
                      ],
                    ),
                  )
                : RefreshIndicator(
                    onRefresh: _loadImages,
                    child: ListView.builder(
                      itemCount: _images.length,
                      itemBuilder: (context, index) {
                        final image = _images[index];
                        return Card(
                          margin: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                          child: ListTile(
                            leading: ClipRRect(
                              borderRadius: BorderRadius.circular(8),
                              child: Image.network(
                                image.url,
                                width: 60,
                                height: 60,
                                fit: BoxFit.cover,
                                loadingBuilder: (context, child, loadingProgress) {
                                  if (loadingProgress == null) return child;
                                  return Container(
                                    width: 60,
                                    height: 60,
                                    color: Colors.grey.shade200,
                                    child: Center(
                                      child: CircularProgressIndicator(
                                        value: loadingProgress.expectedTotalBytes != null
                                            ? loadingProgress.cumulativeBytesLoaded /
                                                loadingProgress.expectedTotalBytes!
                                            : null,
                                      ),
                                    ),
                                  );
                                },
                                errorBuilder: (context, error, stackTrace) {
                                  return Container(
                                    width: 60,
                                    height: 60,
                                    color: Colors.grey.shade300,
                                    child: Icon(Icons.error, color: Colors.red),
                                  );
                                },
                              ),
                            ),
                            title: Text(
                              image.originalName,
                              style: TextStyle(fontWeight: FontWeight.bold),
                            ),
                            subtitle: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text('📁 ${image.filename}'),
                                Text('📏 ${image.width}x${image.height}'),
                                Text('💾 ${image.fileSizeFormatted}'),
                                Text('🕒 ${image.createdAt.toString().substring(0, 16)}'),
                              ],
                            ),
                            trailing: PopupMenuButton(
                              itemBuilder: (context) => [
                                PopupMenuItem(
                                  value: 'view',
                                  child: Row(
                                    children: [
                                      Icon(Icons.visibility),
                                      SizedBox(width: 8),
                                      Text('Voir'),
                                    ],
                                  ),
                                ),
                                PopupMenuItem(
                                  value: 'delete',
                                  child: Row(
                                    children: [
                                      Icon(Icons.delete, color: Colors.red),
                                      SizedBox(width: 8),
                                      Text('Supprimer', style: TextStyle(color: Colors.red)),
                                    ],
                                  ),
                                ),
                              ],
                              onSelected: (value) {
                                if (value == 'view') {
                                  // Ouvrir l'image en plein écran
                                  showDialog(
                                    context: context,
                                    builder: (context) => Dialog(
                                      child: Column(
                                        mainAxisSize: MainAxisSize.min,
                                        children: [
                                          AppBar(
                                            title: Text(image.originalName),
                                            automaticallyImplyLeading: false,
                                            actions: [
                                              IconButton(
                                                icon: Icon(Icons.close),
                                                onPressed: () => Navigator.of(context).pop(),
                                              ),
                                            ],
                                          ),
                                          Flexible(
                                            child: Image.network(
                                              image.url,
                                              fit: BoxFit.contain,
                                            ),
                                          ),
                                        ],
                                      ),
                                    ),
                                  );
                                } else if (value == 'delete') {
                                  _deleteImage(image);
                                }
                              },
                            ),
                            onTap: () {
                              // Afficher les détails de l'image
                              showDialog(
                                context: context,
                                builder: (context) => AlertDialog(
                                  title: Text('Détails de l\'image'),
                                  content: SingleChildScrollView(
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      mainAxisSize: MainAxisSize.min,
                                      children: [
                                        Text('ID: ${image.id}'),
                                        Text('Nom original: ${image.originalName}'),
                                        Text('Fichier: ${image.filename}'),
                                        Text('Type: ${image.mimeType}'),
                                        Text('Taille: ${image.fileSizeFormatted}'),
                                        Text('Dimensions: ${image.width}x${image.height}'),
                                        Text('Créé: ${image.createdAt}'),
                                        Text('Modifié: ${image.updatedAt}'),
                                        SizedBox(height: 16),
                                        Text('URL:', style: TextStyle(fontWeight: FontWeight.bold)),
                                        SelectableText(
                                          image.url,
                                          style: TextStyle(fontSize: 12),
                                        ),
                                      ],
                                    ),
                                  ),
                                  actions: [
                                    TextButton(
                                      onPressed: () => Navigator.of(context).pop(),
                                      child: Text('Fermer'),
                                    ),
                                  ],
                                ),
                              );
                            },
                          ),
                        );
                      },
                    ),
                  ),
          ),
        ],
      ),
    );
  }
}
```

---

## 🔧 Configuration des Permissions

### Android (`android/app/src/main/AndroidManifest.xml`)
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
    
    <application
        android:label="Orienta"
        android:name="${applicationName}"
        android:icon="@mipmap/ic_launcher"
        android:usesCleartextTraffic="true">
        
        <!-- Reste de votre configuration -->
    </application>
</manifest>
```

### iOS (`ios/Runner/Info.plist`)
```xml
<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE plist PUBLIC "-//Apple//DTD PLIST 1.0//EN" "http://www.apple.com/DTDs/PropertyList-1.0.dtd">
<plist version="1.0">
<dict>
    <!-- Vos autres configurations -->
    
    <!-- Permissions caméra et galerie -->
    <key>NSCameraUsageDescription</key>
    <string>Cette app a besoin d'accéder à la caméra pour prendre des photos</string>
    
    <key>NSPhotoLibraryUsageDescription</key>
    <string>Cette app a besoin d'accéder à la galerie pour sélectionner des images</string>
    
    <!-- Autoriser HTTP (pour localhost) -->
    <key>NSAppTransportSecurity</key>
    <dict>
        <key>NSAllowsArbitraryLoads</key>
        <true/>
    </dict>
</dict>
</plist>
```

---

## 🚨 Résolution des Problèmes de Connexion

### 🔧 Problèmes Courants et Solutions

#### 1. **Erreur "Network unreachable"**
```
❌ Problème: L'app ne peut pas atteindre l'API
✅ Solutions:
```
- Vérifiez que **XAMPP** est démarré (Apache + MySQL)
- Testez l'URL dans votre navigateur: `http://127.0.0.1:8000/api/images`
- Vérifiez que le serveur Laravel est démarré avec `php artisan serve`

#### 2. **Erreur "Connection refused"**
```
❌ Problème: Connexion refusée
✅ Solutions selon votre environnement:
```

**Pour émulateur Android:**
```dart
static const String _baseUrl = 'http://10.0.2.2:8000';
```

**Pour appareil physique Android/iOS:**
```dart
// Remplacez XXX.XXX.XXX.XXX par l'IP de votre PC
static const String _baseUrl = 'http://192.168.1.XXX:8000';
```

**Pour trouver l'IP de votre PC:**
```bash
# Windows
ipconfig

# Cherchez "Adresse IPv4" dans "Carte Ethernet" ou "Carte WiFi"
# Exemple: 192.168.1.100
```

#### 3. **Erreur "CORS"**
```
✅ Déjà configuré dans l'API Laravel - Pas d'action requise
```

#### 4. **Erreur "Timeout"**
```
❌ Problème: Délai d'attente dépassé
✅ Solutions:
```
- Vérifiez votre connexion réseau
- Augmentez le timeout dans le code:
```dart
final response = await http.get(
  Uri.parse('$_baseUrl/api/images'),
  headers: _headers,
).timeout(Duration(seconds: 30)); // Augmenté à 30 secondes
```

---

## 🧪 Instructions de Test

### 1. **Installation et configuration**
```bash
# Dans votre projet Flutter
flutter pub get
```

### 2. **Test de connexion basique**
```bash
# Vérifiez que l'API est accessible
curl http://127.0.0.1:8000/api/images

# Réponse attendue:
# {"data":[...]}
```

### 3. **Ajout de la page de test dans votre app**
```dart
// Dans votre main.dart ou routes
import 'pages/test_api_page.dart';

// Ajouter la route
routes: {
  '/test-api': (context) => TestApiPage(),
},

// Ou navigation directe
Navigator.push(
  context,
  MaterialPageRoute(builder: (context) => TestApiPage()),
);
```

### 4. **Test complet de l'API**
1. **Lancer votre app Flutter**
2. **Naviguer vers la page de test**
3. **Vérifier la connexion** (statut vert = OK)
4. **Tester l'upload** d'une image
5. **Vérifier la liste** des images
6. **Tester la suppression** d'une image

---

## 📊 Format des Réponses API

### ✅ Upload réussi (201)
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
    "url": "http://127.0.0.1:8000/storage/images/image_550e8400-e29b-41d4-a716-446655440000.jpg",
    "created_at": "2025-08-07T10:30:00.000000Z",
    "updated_at": "2025-08-07T10:30:00.000000Z"
  }
}
```

### ✅ Liste des images (200)
```json
{
  "data": [
    {
      "id": 1,
      "filename": "image_550e8400-e29b-41d4-a716-446655440000.jpg",
      "original_name": "mon_image.jpg",
      "file_size": 1048576,
      "file_size_formatted": "1.00 MB",
      "width": 1920,
      "height": 1080,
      "mime_type": "image/jpeg",
      "url": "http://127.0.0.1:8000/storage/images/image_550e8400-e29b-41d4-a716-446655440000.jpg",
      "created_at": "2025-08-07T10:30:00.000000Z",
      "updated_at": "2025-08-07T10:30:00.000000Z"
    }
  ]
}
```

### ❌ Erreur de validation (422)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "image": ["The image field is required."],
    "original_name": ["The original name field is required."]
  }
}
```

### ❌ Image non trouvée (404)
```json
{
  "message": "Image not found"
}
```

---

## 🎯 Checklist de Test

### ✅ Avant de commencer
- [ ] XAMPP démarré (MySQL seulement)
- [ ] Serveur Laravel démarré avec `php artisan serve`
- [ ] API accessible dans le navigateur: `http://127.0.0.1:8000/api/images`
- [ ] Dépendances Flutter installées
- [ ] Permissions configurées

### ✅ Tests de base
- [ ] Test de connexion réussi
- [ ] Liste des images fonctionne
- [ ] Upload d'image fonctionne
- [ ] Affichage d'image fonctionne
- [ ] Suppression d'image fonctionne

### ✅ Tests avancés
- [ ] Gestion d'erreurs réseau
- [ ] Upload de gros fichiers
- [ ] Formats d'image variés (JPG, PNG, etc.)
- [ ] Comportement hors ligne

---

## 🚀 Prêt pour l'Intégration !

Une fois tous les tests passés, vous pouvez intégrer ce service dans votre app **Orienta** pour la gestion des images des universités.

**L'API Laravel est opérationnelle et prête pour votre équipe Flutter !** 🎉
