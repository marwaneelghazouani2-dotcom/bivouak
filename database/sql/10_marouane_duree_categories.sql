-- Durée de location selon le matériel : minimum et maximum de jours par catégorie
-- NULL = pas de limite. Le contrôle est fait par Laravel (Client\ReservationController).
-- Propriétaire : Marouane

ALTER TABLE CATEGORIE
    ADD COLUMN IF NOT EXISTS duree_min INT NULL,
    ADD COLUMN IF NOT EXISTS duree_max INT NULL;
