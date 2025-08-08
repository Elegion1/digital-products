# Digital Products E-commerce API

Una API REST completa per un e-commerce di prodotti digitali costruita con Laravel.

## 🚀 Caratteristiche

- **CRUD completo** per prodotti, categorie e tag
- **Filtraggio avanzato** per nome, categoria e tag
- **Paginazione** integrata
- **Gestione immagini** per i prodotti
- **Validazione robusta** delle richieste
- **Test suite completa** con 43 test e 205 asserzioni
- **Architettura pulita** con API Resources e Form Requests

## 📋 Requisiti

- PHP 8.2+
- Laravel 11+
- MySQL 8.0+
- Composer

## 🛠 Installazione

1. **Clona il repository**
```bash
git clone <repository-url>
cd digital-products
```

2. **Installa le dipendenze**
```bash
composer install
```

3. **Configura l'ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configura il database**
Modifica il file `.env` con le tue credenziali MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=digital_products
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. **Esegui le migrazioni**
```bash
php artisan migrate
```

6. **Popola il database (opzionale)**
```bash
php artisan db:seed
```

7. **Avvia il server**
```bash
php artisan serve
```

## 📖 Documentazione API

### Base URL
```
http://localhost:8000/api
```

### Endpoints Prodotti

#### Lista Prodotti
```http
GET /api/products
```

**Parametri query opzionali:**
- `search` - Ricerca per nome prodotto
- `category_id` - Filtra per categoria
- `tag_id` - Filtra per tag  
- `page` - Numero pagina (default: 1)
- `per_page` - Elementi per pagina (default: 12)

**Risposta di successo (200):**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Corso Laravel Avanzato",
      "description": "Un corso completo su Laravel",
      "price": "99.99",
      "is_active": true,
      "category": {
        "id": 1,
        "name": "Corsi",
        "slug": "corsi"
      },
      "images": [
        {
          "id": 1,
          "path": "products/image.jpg",
          "url": "http://localhost:8000/storage/products/image.jpg",
          "alt_text": "Corso Laravel"
        }
      ],
      "tags": [
        {
          "id": 1,
          "name": "PHP",
          "slug": "php"
        }
      ]
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 3,
    "per_page": 12,
    "total": 35
  }
}
```

#### Crea Prodotto
```http
POST /api/products
```

**Corpo richiesta:**
```json
{
  "name": "Nome Prodotto",
  "description": "Descrizione dettagliata",
  "price": 49.99,
  "category_id": 1,
  "tag_ids": [1, 2, 3],
  "is_active": true
}
```

**Risposta di successo (201):**
```json
{
  "data": {
    "id": 15,
    "name": "Nome Prodotto",
    "description": "Descrizione dettagliata",
    "price": "49.99",
    "is_active": true,
    "category": {
      "id": 1,
      "name": "E-books",
      "slug": "e-books"
    },
    "tags": [
      {
        "id": 1,
        "name": "Premium",
        "slug": "premium"
      },
      {
        "id": 2,
        "name": "Bestseller",
        "slug": "bestseller"
      }
    ],
    "images": []
  }
}
```

#### Visualizza Prodotto
```http
GET /api/products/{id}
```

**Esempio:**
```http
GET /api/products/1
```

**Risposta di successo (200):**
```json
{
  "data": {
    "id": 1,
    "name": "Corso Laravel Avanzato",
    "description": "Un corso completo per imparare Laravel",
    "price": "99.99",
    "is_active": true,
    "category": {
      "id": 1,
      "name": "E-books",
      "slug": "e-books"
    },
    "images": [
      {
        "id": 1,
        "path": "products/corso-laravel.jpg",
        "url": "http://localhost:8000/storage/products/corso-laravel.jpg",
        "alt_text": "Corso Laravel Avanzato"
      }
    ],
    "tags": [
      {
        "id": 1,
        "name": "Premium",
        "slug": "premium"
      },
      {
        "id": 2,
        "name": "Nuovo",
        "slug": "nuovo"
      }
    ]
  }
}
```

#### Aggiorna Prodotto
```http
PUT /api/products/{id}
```

**Esempio:**
```http
PUT /api/products/1
```

**Corpo richiesta:**
```json
{
  "name": "Corso Laravel Avanzato - Aggiornato",
  "description": "Un corso completo e aggiornato per imparare Laravel",
  "price": 79.99,
  "category_id": 1,
  "tag_ids": [1, 3],
  "is_active": true
}
```

**Risposta di successo (200):**
```json
{
  "data": {
    "id": 1,
    "name": "Corso Laravel Avanzato - Aggiornato",
    "description": "Un corso completo e aggiornato per imparare Laravel",
    "price": "79.99",
    "is_active": true,
    "category": {
      "id": 1,
      "name": "E-books",
      "slug": "e-books"
    },
    "tags": [
      {
        "id": 1,
        "name": "Premium",
        "slug": "premium"
      },
      {
        "id": 3,
        "name": "Bestseller",
        "slug": "bestseller"
      }
    ],
    "images": []
  }
}
```

#### Elimina Prodotto
```http
DELETE /api/products/{id}
```

**Esempio:**
```http
DELETE /api/products/1
```

**Risposta di successo (200):**
```json
{
  "success": true,
  "message": "Prodotto eliminato con successo"
}
```

#### Operazioni Bulk sui Prodotti

##### Attiva Prodotti in Massa
```http
POST /api/products/bulk-activate
```

**Corpo richiesta:**
```json
{
  "product_ids": [1, 2, 3, 4, 5]
}
```

**Risposta di successo (200):**
```json
{
  "success": true,
  "message": "5 prodotti attivati con successo"
}
```

##### Disattiva Prodotti in Massa
```http
POST /api/products/bulk-deactivate
```

**Corpo richiesta:**
```json
{
  "product_ids": [1, 2, 3, 4, 5]
}
```

**Risposta di successo (200):**
```json
{
  "success": true,
  "message": "5 prodotti disattivati con successo"
}
```

##### Elimina Prodotti in Massa
```http
POST /api/products/bulk-delete
```

**Corpo richiesta:**
```json
{
  "product_ids": [1, 2, 3, 4, 5]
}
```

**Risposta di successo (200):**
```json
{
  "success": true,
  "message": "5 prodotti eliminati con successo"
}
```

#### Gestione Tag sui Prodotti

##### Aggiungi Tag a Prodotto
```http
POST /api/products/{product_id}/tags
```

**Esempio:**
```http
POST /api/products/1/tags
```

**Corpo richiesta:**
```json
{
  "tag_ids": [1, 2, 3]
}
```

**Risposta di successo (200):**
```json
{
  "data": {
    "id": 1,
    "name": "Corso Laravel Avanzato",
    "description": "Un corso completo per imparare Laravel",
    "price": "99.99",
    "is_active": true,
    "category": {
      "id": 1,
      "name": "E-books",
      "slug": "e-books"
    },
    "tags": [
      {
        "id": 1,
        "name": "Premium",
        "slug": "premium"
      },
      {
        "id": 2,
        "name": "Nuovo",
        "slug": "nuovo"
      },
      {
        "id": 3,
        "name": "Bestseller",
        "slug": "bestseller"
      }
    ],
    "images": []
  }
}
```

##### Rimuovi Tag da Prodotto
```http
DELETE /api/products/{product_id}/tags
```

**Esempio:**
```http
DELETE /api/products/1/tags
```

**Corpo richiesta:**
```json
{
  "tag_ids": [1, 2]
}
```

**Risposta di successo (200):**
```json
{
  "data": {
    "id": 1,
    "name": "Corso Laravel Avanzato",
    "description": "Un corso completo per imparare Laravel",
    "price": "99.99",
    "is_active": true,
    "category": {
      "id": 1,
      "name": "E-books",
      "slug": "e-books"
    },
    "tags": [
      {
        "id": 3,
        "name": "Bestseller",
        "slug": "bestseller"
      }
    ],
    "images": []
  }
}
```

##### Sincronizza Tag su Prodotto
```http
PUT /api/products/{product_id}/tags
```

**Esempio:**
```http
PUT /api/products/1/tags
```

**Corpo richiesta:**
```json
{
  "tag_ids": [1, 3, 5]
}
```

**Risposta di successo (200):**
```json
{
  "data": {
    "id": 1,
    "name": "Corso Laravel Avanzato",
    "description": "Un corso completo per imparare Laravel",
    "price": "99.99",
    "is_active": true,
    "category": {
      "id": 1,
      "name": "E-books",
      "slug": "e-books"
    },
    "tags": [
      {
        "id": 1,
        "name": "Premium",
        "slug": "premium"
      },
      {
        "id": 3,
        "name": "Bestseller",
        "slug": "bestseller"
      },
      {
        "id": 5,
        "name": "Avanzato",
        "slug": "avanzato"
      }
    ],
    "images": []
  }
}
```

##### Rimuovi Tutti i Tag da Prodotto
```http
DELETE /api/products/{product_id}/tags/all
```

**Esempio:**
```http
DELETE /api/products/1/tags/all
```

**Risposta di successo (200):**
```json
{
  "data": {
    "id": 1,
    "name": "Corso Laravel Avanzato",
    "description": "Un corso completo per imparare Laravel",
    "price": "99.99",
    "is_active": true,
    "category": {
      "id": 1,
      "name": "E-books",
      "slug": "e-books"
    },
    "tags": [],
    "images": []
  }
}
```

### Endpoints Categorie

#### Lista Categorie
```http
GET /api/categories
```

**Risposta di successo (200):**
```json
{
  "data": [
    {
      "id": 1,
      "name": "E-books",
      "slug": "e-books",
      "description": "Libri digitali e pubblicazioni elettroniche",
      "is_active": true,
      "products_count": 12
    },
    {
      "id": 2,
      "name": "Software",
      "slug": "software",
      "description": "Applicazioni e programmi software",
      "is_active": true,
      "products_count": 8
    }
  ]
}
```

#### Crea Categoria
```http
POST /api/categories
```

**Corpo richiesta:**
```json
{
  "name": "Nome Categoria",
  "description": "Descrizione categoria"
}
```

**Risposta di successo (201):**
```json
{
  "data": {
    "id": 8,
    "name": "Nome Categoria",
    "slug": "nome-categoria",
    "description": "Descrizione categoria",
    "is_active": true,
    "products_count": 0
  }
}
```

#### Visualizza Categoria
```http
GET /api/categories/{id}
```

**Esempio:**
```http
GET /api/categories/1
```

**Risposta di successo (200):**
```json
{
  "data": {
    "id": 1,
    "name": "E-books",
    "slug": "e-books",
    "description": "Libri digitali e pubblicazioni elettroniche",
    "is_active": true,
    "products": [
      {
        "id": 1,
        "name": "Corso Laravel Avanzato",
        "price": "99.99",
        "is_active": true
      },
      {
        "id": 2,
        "name": "Guida PHP Moderna",
        "price": "49.99",
        "is_active": true
      }
    ]
  }
}
```

#### Aggiorna Categoria
```http
PUT /api/categories/{id}
```

**Esempio:**
```http
PUT /api/categories/1
```

**Corpo richiesta:**
```json
{
  "name": "E-books Aggiornati",
  "description": "Libri digitali e pubblicazioni elettroniche aggiornate",
  "is_active": true
}
```

**Risposta di successo (200):**
```json
{
  "data": {
    "id": 1,
    "name": "E-books Aggiornati",
    "slug": "e-books-aggiornati",
    "description": "Libri digitali e pubblicazioni elettroniche aggiornate",
    "is_active": true,
    "products_count": 12
  }
}
```

#### Elimina Categoria
```http
DELETE /api/categories/{id}
```

**Esempio:**
```http
DELETE /api/categories/8
```

**Risposta di successo (200):**
```json
{
  "message": "Category deleted successfully"
}
```

**Errore se ha prodotti collegati (422):**
```json
{
  "message": "Cannot delete category with associated products"
}
```

### Endpoints Tag

#### Lista Tag
```http
GET /api/tags
```

**Risposta di successo (200):**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Premium",
      "slug": "premium",
      "description": "Prodotti premium di alta qualità",
      "is_active": true,
      "products_count": 5
    },
    {
      "id": 2,
      "name": "Nuovo",
      "slug": "nuovo",
      "description": "Prodotti appena aggiunti al catalogo",
      "is_active": true,
      "products_count": 3
    }
  ]
}
```

#### Crea Tag
```http
POST /api/tags
```

**Corpo richiesta:**
```json
{
  "name": "Nome Tag"
}
```

**Risposta di successo (201):**
```json
{
  "data": {
    "id": 7,
    "name": "Nome Tag",
    "slug": "nome-tag",
    "description": null,
    "is_active": true,
    "products_count": 0
  }
}
```

#### Visualizza Tag
```http
GET /api/tags/{id}
```

**Esempio:**
```http
GET /api/tags/1
```

**Risposta di successo (200):**
```json
{
  "data": {
    "id": 1,
    "name": "Premium",
    "slug": "premium",
    "description": "Prodotti premium di alta qualità",
    "is_active": true,
    "products": [
      {
        "id": 1,
        "name": "Corso Laravel Avanzato",
        "price": "99.99",
        "is_active": true
      },
      {
        "id": 3,
        "name": "Software Professionale",
        "price": "199.99",
        "is_active": true
      }
    ]
  }
}
```

#### Aggiorna Tag
```http
PUT /api/tags/{id}
```

**Esempio:**
```http
PUT /api/tags/1
```

**Corpo richiesta:**
```json
{
  "name": "Premium Plus"
}
```

**Risposta di successo (200):**
```json
{
  "data": {
    "id": 1,
    "name": "Premium Plus",
    "slug": "premium-plus",
    "description": "Prodotti premium di alta qualità",
    "is_active": true,
    "products_count": 5
  }
}
```

#### Elimina Tag
```http
DELETE /api/tags/{id}
```

**Esempio:**
```http
DELETE /api/tags/7
```

**Risposta di successo (200):**
```json
{
  "message": "Tag deleted successfully"
}
```

### Gestione Immagini

#### Carica Immagine
```http
POST /api/products/{product_id}/images
```

**Esempio:**
```http
POST /api/products/1/images
```

**Form Data:**
- `image` - File immagine (jpg, jpeg, png, gif - max 2MB)
- `alt_text` - Testo alternativo (opzionale)

**Esempio con cURL:**
```bash
curl -X POST http://localhost:8000/api/products/1/images \
  -F "image=@/path/to/image.jpg" \
  -F "alt_text=Descrizione immagine"
```

**Risposta di successo (201):**
```json
{
  "data": {
    "id": 5,
    "path": "products/1_1691234567_image.jpg",
    "url": "http://localhost:8000/storage/products/1_1691234567_image.jpg",
    "alt_text": "Descrizione immagine",
    "is_primary": false,
    "sort_order": 1
  }
}
```

**Errore di validazione (422):**
```json
{
  "message": "The image field is required.",
  "errors": {
    "image": ["The image field is required."]
  }
}
```

#### Elimina Immagine
```http
DELETE /api/images/{id}
```

**Esempio:**
```http
DELETE /api/images/5
```

**Risposta di successo (200):**
```json
{
  "success": true,
  "message": "Immagine eliminata con successo"
}
```

**Errore se immagine non esiste (404):**
```json
{
  "message": "No query results for model [App\\Models\\Image] 5"
}
```

## ⚠️ Gestione Errori

### Codici di Stato HTTP
- **200**: Successo
- **201**: Risorsa creata
- **400**: Richiesta malformata
- **404**: Risorsa non trovata
- **422**: Errori di validazione
- **500**: Errore interno del server

### Formato Errori di Validazione (422)
```json
{
  "message": "Il nome del prodotto è obbligatorio. (and 3 more errors)",
  "errors": {
    "name": ["Il nome del prodotto è obbligatorio."],
    "price": ["Il prezzo non può essere negativo."],
    "category_id": ["La categoria selezionata non esiste."]
  }
}
```

### Errori di Sistema (404, 500)
```json
{
  "success": false,
  "message": "Risorsa non trovata"
}
```

**Nota**: In ambiente di sviluppo gli errori 404/500 mostrano dettagli tecnici per il debug. In produzione questi dettagli vengono nascosti per sicurezza.

## 🏗 Architettura

### Struttura del Progetto
```
app/
├── Http/
│   ├── Controllers/        # Controller API
│   ├── Requests/          # Form Request per validazione
│   └── Resources/         # API Resources per trasformazione dati
├── Models/               # Modelli Eloquent
└── ...

database/
├── factories/           # Factory per test e seeding
├── migrations/         # Migrazioni database
└── seeders/           # Seeder per dati iniziali

tests/
├── Feature/           # Test di integrazione
└── Unit/             # Test unitari
```

### Modelli e Relazioni

- **Product**: `belongsTo(Category)`, `belongsToMany(Tag)`, `hasMany(Image)`
- **Category**: `hasMany(Product)`
- **Tag**: `belongsToMany(Product)`
- **Image**: `belongsTo(Product)`

## 🧪 Testing

### Esegui tutti i test
```bash
php artisan test
```

### Esegui test specifici
```bash
php artisan test --filter=ProductApiTest    # Test prodotti
php artisan test --filter=CategoryApiTest   # Test categorie  
php artisan test --filter=TagApiTest        # Test tag
php artisan test --filter=ImageApiTest      # Test immagini
php artisan test tests/Feature/             # Solo test feature
```

### Coverage dei Test
- ✅ **43 test passanti** con **205 asserzioni**
- ✅ CRUD completo per prodotti, categorie e tag
- ✅ Filtraggio e ricerca avanzata
- ✅ Paginazione integrata
- ✅ Gestione immagini con upload e validazione
- ✅ Validazione completa degli input (422 errors)
- ✅ Gestione errori e casi edge
- ✅ Relazioni tra modelli e integrità dati

## 🔒 Validazioni

### Prodotto
- `name`: obbligatorio, stringa, max 255 caratteri
- `description`: obbligatorio, testo
- `price`: obbligatorio, numerico, min 0
- `category_id`: obbligatorio, deve esistere
- `tag_ids`: opzionale, array di ID esistenti
- `is_active`: opzionale, booleano (default: true)

### Categoria
- `name`: obbligatorio, stringa, max 255 caratteri, unico
- `description`: opzionale, testo
- `is_active`: opzionale, booleano (default: true)

### Tag
- `name`: obbligatorio, stringa, max 255 caratteri, unico
- Lo `slug` viene generato automaticamente dal nome
- Altri campi vengono impostati con valori di default

### Immagine
- `image`: obbligatorio, file immagine (jpg, jpeg, png, gif), max 2MB
- `alt_text`: opzionale, stringa, max 255 caratteri

## 📊 Database Schema

### Tabelle Principali

**products**
- id, name, description, price, is_active, category_id, timestamps

**categories** 
- id, name, slug, description, is_active, timestamps

**tags**
- id, name, slug, description, is_active, timestamps

**product_tag** (pivot)
- product_id, tag_id

**images**
- id, product_id, path, alt_text, is_primary, sort_order, timestamps

## 🚀 Deploy

1. **Configura l'ambiente di produzione**
2. **Esegui le migrazioni**
```bash
php artisan migrate --force
```
3. **Ottimizza le performance**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

# digital-products
