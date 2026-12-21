
-- Opdracht 5 - Overzicht geleverde producten
-- Scenario 01: Leveringen binnen een periode

DROP PROCEDURE IF EXISTS GetOverzichtGeleverdeProducten;

DELIMITER $$

CREATE PROCEDURE GetOverzichtGeleverdeProducten(
    IN pStartdatum DATE,
    IN pEinddatum DATE
)
BEGIN
    SELECT
        l.Id AS LeverancierId,
        l.Naam AS NaamLeverancier,
        l.ContactPersoon,
        p.Id AS ProductId,
        p.Naam AS Productnaam,
        SUM(ppl.Aantal) AS TotaalGeleverd

    FROM productperleverancier AS ppl

    INNER JOIN leverancier AS l
        ON ppl.LeverancierId = l.Id

    INNER JOIN product AS p
        ON ppl.ProductId = p.Id

    WHERE ppl.DatumLevering BETWEEN
        pStartdatum AND pEinddatum

    GROUP BY
        l.Id,
        l.Naam,
        l.ContactPersoon,
        p.Id,
        p.Naam

    ORDER BY
        l.Naam ASC,
        p.Naam ASC;
END$$

DELIMITER ;

