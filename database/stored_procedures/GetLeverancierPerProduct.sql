
-- Opdracht 4 - Scenario 02 en 03
-- Leveranciergegevens per product bekijken

DROP PROCEDURE IF EXISTS GetLeverancierPerProduct;

DELIMITER $$

CREATE PROCEDURE GetLeverancierPerProduct(
    IN pProductId INT
)
BEGIN
    SELECT
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        c.Straat,
        c.Huisnummer,
        c.Postcode,
        c.Stad

    FROM productperleverancier AS ppl

    INNER JOIN leverancier AS l
        ON ppl.LeverancierId = l.Id

    LEFT JOIN contact AS c
        ON l.ContactId = c.Id

    WHERE ppl.ProductId = pProductId

    ORDER BY ppl.Id

    LIMIT 1;
END$$

DELIMITER ;
