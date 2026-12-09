# Entity Relationship Diagram (ERD) — SIPAD

```mermaid
erDiagram
    PERANGKAT_DAERAH ||--o{ USERS : "memiliki"
    PERANGKAT_DAERAH ||--o{ PERMINTAAN : "mengajukan"
    USERS ||--o{ PERMINTAAN : "pemohon_id"
    USERS ||--o{ PERMINTAAN : "developer_id"
    PERMINTAAN ||--o{ RIWAYAT_STATUS : "memiliki"
    PERMINTAAN ||--o{ LAMPIRAN : "memiliki"
    USERS ||--o{ RIWAYAT_STATUS : "diubah_oleh"
    USERS ||--o{ LAMPIRAN : "diunggah_oleh"

    PERANGKAT_DAERAH {
        bigint id PK
        varchar kode UK
        varchar nama
        varchar jenis
        timestamps
    }
    USERS {
        bigint id PK
        bigint perangkat_daerah_id FK
        varchar name
        varchar username UK
        varchar email
        varchar password
        varchar role
        boolean is_active
        timestamps
    }
    PERMINTAAN {
        bigint id PK
        varchar kode_tiket UK
        bigint pemohon_id FK
        bigint perangkat_daerah_id FK
        bigint developer_id FK "nullable"
        varchar judul
        varchar jenis
        text deskripsi
        date target_selesai
        varchar prioritas "nullable"
        varchar status
        text alasan_penolakan "nullable"
        timestamps
        timestamp deleted_at "soft delete"
    }
    RIWAYAT_STATUS {
        bigint id PK
        bigint permintaan_id FK
        varchar dari_status "nullable"
        varchar ke_status
        bigint diubah_oleh FK
        text catatan "nullable"
        timestamp created_at
    }
    LAMPIRAN {
        bigint id PK
        bigint permintaan_id FK
        bigint diunggah_oleh FK
        varchar nama_asli
        varchar path
        varchar mime
        unsigned_int ukuran
        timestamps
    }
```
