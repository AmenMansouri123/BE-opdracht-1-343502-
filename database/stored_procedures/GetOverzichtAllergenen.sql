-- Opdracht 4 - Scenario 01
-- Overzicht Allergenen

DROP PROCEDURE IF EXISTS GetOverzichtAllergenen;

DELIMITER $$

CREATE PROCEDURE GetOverzichtAllergenen(
    IN pAllergeenId INT
)
BEGIN
    SELECT
        p.Id,
        p.Naam,

        GROUP_CONCAT(
            DISTINCT a.Naam
            ORDER BY a.Naam
            SEPARATOR ', '
        ) AS Allergenen,

        GROUP_CONCAT(
            DISTINCT a.Omschrijving
            ORDER BY a.Omschrijving
            SEPARATOR ', '
        ) AS Omschrijving,

        m.AantalAanwezig

    FROM product AS p

    INNER JOIN productperallergeen AS pa
        ON p.Id = pa.ProductId

    INNER JOIN allergeen AS a
        ON pa.AllergeenId = a.Id

    LEFT JOIN (
        SELECT
            ProductId,
            SUM(AantalAanwezig) AS AantalAanwezig
        FROM magazijn
        GROUP BY ProductId
    ) AS m
        ON p.Id = m.ProductId

    WHERE
        pAllergeenId IS NULL
        OR EXISTS (
            SELECT 1
            FROM productperallergeen AS filter_pa
            WHERE filter_pa.ProductId = p.Id
              AND filter_pa.AllergeenId = pAllergeenId
        )

    GROUP BY
        p.Id,
        p.Naam,
        m.AantalAanwezig

    ORDER BY p.Naam ASC;
END$$

DELIMITER ;
