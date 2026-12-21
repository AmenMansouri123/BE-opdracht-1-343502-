
-- Opdracht 5 - Scenario 02
-- Specificatie geleverde producten

DROP PROCEDURE IF EXISTS GetSpecificatieGeleverdeProducten;

DELIMITER $$

CREATE PROCEDURE GetSpecificatieGeleverdeProducten(
    IN pLeverancierId INT,
    IN pProductId INT,
    IN pStartdatum DATE,
    IN pEinddatum DATE
)
BEGIN
    SELECT
        DatumLevering,
        Aantal
    FROM productperleverancier
    WHERE LeverancierId = pLeverancierId
      AND ProductId = pProductId
      AND DatumLevering BETWEEN pStartdatum AND pEinddatum
    ORDER BY DatumLevering ASC, Id ASC;
END$$

DELIMITER ;
