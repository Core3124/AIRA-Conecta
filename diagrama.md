    erDiagram
    users ||--o| job_applications : "se postula"
    offers ||--o| job_applications : "recibe"
    users ||..o| sessions : "sesiones (sin FK)"
    users ||..o| password_reset_tokens : "por correo (sin FK)"

    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at "nullable"
        varchar password
        varchar remember_token "nullable"
        varchar phone "nullable"
        varchar location "nullable"
        varchar specialty "nullable"
        varchar academic_level "nullable"
        varchar availability_status "nullable"
        json skills "nullable"
        json experiences "nullable"
        json courses "nullable"
        json languages "nullable"
        varchar photo "nullable"
        varchar role "default estudiante - estudiante o admin"
        boolean is_active "default true"
        timestamp created_at
        timestamp updated_at
    }

    offers {
        bigint id PK
        varchar title
        varchar company
        text description
        varchar specialty "nullable"
        varchar location "nullable"
        varchar job_type "nullable"
        varchar modality "nullable"
        text requirements "nullable"
        varchar status "default abierta - abierta o cerrada"
        timestamp created_at
        timestamp updated_at
    }

    job_applications {
        bigint id PK
        bigint user_id FK "unico junto a offer_id"
        bigint offer_id FK "unico junto a user_id"
        varchar status "default En revision"
        timestamp created_at "fecha de envio"
        timestamp updated_at
    }

    sessions {
        varchar id PK
        bigint user_id "nullable"
        varchar ip_address "nullable"
        text user_agent "nullable"
        longtext payload
        int last_activity
    }

    password_reset_tokens {
        varchar email PK
        varchar token
        timestamp created_at "nullable"
    }

    cache {
        varchar key PK
        mediumtext value
        bigint expiration
    }

    cache_locks {
        varchar key PK
        varchar owner
        bigint expiration
    }

    jobs {
        bigint id PK
        varchar queue
        longtext payload
        smallint attempts
        int reserved_at "nullable"
        int available_at
        int created_at
    }

    job_batches {
        varchar id PK
        varchar name
        int total_jobs
        int pending_jobs
        int failed_jobs
        longtext failed_job_ids
        mediumtext options "nullable"
        int cancelled_at "nullable"
        int created_at
        int finished_at "nullable"
    }

    failed_jobs {
        bigint id PK
        varchar uuid UK
        varchar connection
        varchar queue
        longtext payload
        longtext exception
        timestamp failed_at
    }
