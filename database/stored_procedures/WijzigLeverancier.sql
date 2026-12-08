DROP PROCEDURE IF EXISTS WijzigLeverancier;

DELIMITER $$

CREATE PROCEDURE WijzigLeverancier(
    IN p_Id INT,
    IN p_Naam VARCHAR(100),
    IN p_ContactPersoon VARCHAR(100),
    IN p_LeverancierNummer VARCHAR(20),
    IN p_Mobiel VARCHAR(20),
    IN p_Straat VARCHAR(100),
    IN p_Huisnummer INT,
    IN p_Postcode VARCHAR(10),
    IN p_Stad VARCHAR(100)
)
BEGIN
    DECLARE v_ContactId INT DEFAULT NULL;

    -- Bij een databasefout alles terugdraaien
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    -- ContactId van leverancier ophalen
    SELECT ContactId
    INTO v_ContactId
    FROM leverancier
    WHERE Id = p_Id
    FOR UPDATE;

    -- Controleren of leverancier een contact heeft
    IF v_ContactId IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Leverancier of contact bestaat niet';
    END IF;

    -- Leveranciergegevens wijzigen
    UPDATE leverancier
    SET
        Naam = p_Naam,
        ContactPersoon = p_ContactPersoon,
        LeverancierNummer = p_LeverancierNummer,
        Mobiel = p_Mobiel,
        DatumGewijzigd = NOW(6)
    WHERE Id = p_Id;

    -- Contactgegevens wijzigen
    UPDATE contact
    SET
        Straat = p_Straat,
        Huisnummer = p_Huisnummer,
        Postcode = p_Postcode,
        Stad = p_Stad,
        DatumGewijzigd = NOW(6)
    WHERE Id = v_ContactId;

    COMMIT;
END $$

DELIMITER ;
