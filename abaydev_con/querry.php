SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
ALTER PROCEDURE [dbo].[lx_Web_Knit_Matching]
@pPO VARCHAR(50),
@type INT =1
AS
BEGIN
SET NOCOUNT ON;

DECLARE @Today DATETIME;
SET @Today = CONVERT(DATETIME, CONVERT(VARCHAR(10), GETDATE(), 120), 120);
IF @pPO = '2059-2403A' RETURN;
IF (@type=1)
BEGIN
SELECT
cr.xSymbol,
p.xPO,
c.xMColor,
x.xMVat as xLot,
x.xSize,
x.xGroup,
x.xLINE AS xLINE,
m.xModel,
m.xTagStr as xGauge,
w.xName AS xProcess,
CASE WHEN x.xLevel <= 2000 THEN 3
    ELSE 0
    -- CASE
    -- WHEN w.xName IN ('Plaket L&R') THEN 2
    -- WHEN w.xName IN ('Plaket Kanan','Plaket Kiri') THEN 1
    -- ELSE 0 END
    END AS isPrimary,
    x.xMQty,
    x.xIQty,
    x.xKQty,
    x.xMQty - x.xKQty AS xCQty
    FROM (
    SELECT
    k.rPO_ID,
    k.rMColor_ID,
    k.xMVat,
    k.xSize,
    k.xTag % 1000 as xGroup,
    max(v.xLINE) as xLINE,
    v.rWork_ID,
    SUM(v.xMQty) AS xMQty,
    SUM(v.xIQty) AS xIQty,
    SUM(v.xKQty) AS xKQty,
    v.xLevel,
    max(v.rMach_Id) as rMach_Id
    FROM (
    SELECT
    m.xCardK,
    m.rWork_ID,
    minL,
    maxL,
    CASE WHEN m.minL <> m.maxL THEN m.minL + ',' + m.maxL ELSE m.maxL END AS xLINE,
    SUM(m.xIQty) AS xIQty,
    SUM(m.xMQty) AS xMQty,
    SUM(m.xKQty) AS xKQty,
    m.xLevel,
    max(m.rMach_Id) as rMach_Id
    FROM (
    -- 发 织 -- MASTER QTY
    SELECT
    c.xCard / 100000 AS xCardK,
    pc.rWork_ID,
    SUM(c.xQty) AS xMQty,
    0 as xIQty,
    0 AS xKQty,
    -- 0 AS xQQty,
    -- 0 AS xKRQty,
    -- 0 AS xQRQty,
    NULL AS minL,
    NULL AS maxL,
    NULL AS xWeight,
    w.xLevel,
    0 as rMach_Id
    FROM pt_card (NOLOCK) AS c
    INNER JOIN pt_process (NOLOCK) AS pc ON c.rProc_ID = pc.sID
    INNER JOIN pt_prod (NOLOCK) AS p ON c.rPO_ID = p.sID
    LEFT JOIN pt_prod_working (NOLOCK) AS w ON p.sID = w.mID AND pc.rWork_ID = w.rWork_ID
    WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
    AND p.xPO <> '2059-2403A'
        AND ISNULL(c.xAddType, 0) <> 11
            AND p.xDate > '2024-01-01'
            GROUP BY c.xCard / 100000, pc.rWork_ID, w.xLevel

            UNION ALL

            -- ISSUE KNITTING
            select
            n.rCard_ID / 100000 AS xCardK,
            n.rWork_ID,
            0 AS xMQty,
            sum(n.xQty) as xIQty,
            0 AS xKQty,
            -- 0 AS xQQty,
            -- 0 AS xKRQty,
            -- 0 AS xQRQty,
            MIN(REPLACE(h.xArea, 'LINE ', '')) AS minL,
            MAX(REPLACE(h.xArea, 'LINE ', '')) AS maxL,
            0 AS xWeight,
            w.xLevel, max(n.rMach_Id) as rMach_Id
            from lt_sum_issue61 (NOLOCK) as m
            inner join lt_sum_issue61_card (nolock) as n on m.sid=n.mid
            inner join pt_prod(nolock) as p on m.rPO_ID = p.sID
            LEFT JOIN pt_prod_working AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
            LEFT JOIN zt_machine (NOLOCK) AS h ON n.rMach_Id = h.sId
            where p.xIsDone = 0 and p.xPO LIKE '%' + @pPO + '%'
            AND p.xPO <> '2059-2403A'
                group by n.rCard_ID / 100000, n.rWork_ID, w.xLevel

                UNION ALL
                -- 织 机
                SELECT -- RCVD KNITTING
                u.xCardK,
                u.rWork_ID,
                0 AS xMQty,
                0 as xIQty,
                SUM(u.xQty) AS xKQty,
                -- 0 AS xQQty,
                -- 0 AS xKRQty,
                -- 0 AS xQRQty,
                MIN(u.minL) AS minL,
                MAX(u.maxL) AS maxL,
                SUM(xWeight) AS xWeight,
                u.xLevel,
                max(u.rMach_Id) as rMach_Id
                FROM (
                SELECT -- RCVD KNIT
                n.rCard_ID / 100000 AS xCardK,
                n.rWork_ID,
                SUM(n.xQty) AS xQty,
                MIN(REPLACE(h.xArea, 'LINE ', '')) AS minL,
                MAX(REPLACE(h.xArea, 'LINE ', '')) AS maxL,
                SUM(n.xPWgt) AS xWeight,
                w.xLevel, max(n.rMach_Id) as rMach_Id
                FROM lt_sum_receive61 (NOLOCK) AS m
                INNER JOIN lt_sum_receive61_card (NOLOCK) AS n ON m.sid = n.mid
                INNER JOIN pt_prod (NOLOCK) AS p ON m.rPO_ID = p.sID
                LEFT JOIN pt_prod_working (NOLOCK) AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
                LEFT JOIN zt_machine (NOLOCK) AS h ON n.rMach_Id = h.sId
                WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                AND p.xPO <> '2059-2403A'
                    AND p.xDate > '2024-01-01'
                    GROUP BY n.rCard_ID / 100000, n.rWork_ID, w.xLevel

                    UNION ALL
                    SELECT -- RAJUT DILUAR
                    n.rCard_ID / 100000 AS xCardK,
                    n.rWork_ID,
                    SUM(n.xQty) AS xQty,
                    '03' AS minL,
                    '03' AS maxL,
                    SUM(n.xPWgt) AS xWeight,
                    w.xLevel,
                    0 as rMach_Id
                    FROM ot_sum_receive (NOLOCK) AS m
                    INNER JOIN ot_sum_receive_card (NOLOCK) AS n ON m.sid = n.mid
                    INNER JOIN pt_prod (NOLOCK) AS p ON m.rPO_ID = p.sID
                    LEFT JOIN pt_prod_working AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
                    WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                    AND p.xDate > '2024-01-01'
                    AND p.xPO <> '2059-2403A'
                        AND m.xExtType = 1
                        GROUP BY n.rCard_ID / 100000, n.rWork_ID, w.xLevel
                        ) AS u
                        GROUP BY u.xCardK, u.rWork_ID, u.xLevel

                        -- UNION ALL
                        -- -- 查 片 -- RCVD QC KNIT
                        -- SELECT
                        -- n.rCard_ID / 100000 AS xCardK,
                        -- w.rCardWork_ID1 AS rWork_ID,
                        -- 0 AS xMQty,
                        -- 0 as xIQty,
                        -- 0 AS xKQty,
                        -- SUM(n.xQty) AS xQQty,
                        -- 0 AS xKRQty,
                        -- 0 AS xQRQty,
                        -- NULL AS minL,
                        -- NULL AS maxL,
                        -- SUM(n.xPWgt) AS xWeight,
                        -- w.xLevel,0 as rMach_Id
                        -- FROM lt_sum_receive62 (NOLOCK) AS m
                        -- INNER JOIN lt_sum_receive62_card (NOLOCK) AS n ON m.sid = n.mid
                        -- INNER JOIN pt_prod (NOLOCK) AS p ON m.rPO_ID = p.sID
                        -- INNER JOIN pt_prod_working AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
                        -- INNER JOIN zt_working AS pw ON w.rCardWork_ID1 = pw.sID
                        -- INNER JOIN zt_working AS sw ON n.rWork_ID = sw.sID
                        -- WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                        -- AND 'QC ' + pw.xName = sw.xName
                        -- AND p.xDate > '2024-01-01'
                        -- AND w.xIsRework = 0
                        -- GROUP BY n.rCard_ID / 100000, w.rCardWork_ID1, w.xLevel

                        -- UNION ALL
                        -- -- 查 片 返 工 -- QC REWORK TO KNIT
                        -- SELECT
                        -- n.rCard_ID / 100000 AS xCardK,
                        -- pc.rWork_ID,
                        -- 0 AS xMQty,
                        -- 0 as xIQty,
                        -- 0 AS xKQty,
                        -- 0 AS xQQty,
                        -- 0 AS xKRQty,
                        -- SUM(CASE WHEN m.rSDept_ID IN (10118, 10119) THEN n.xQty ELSE 0 END) AS xQRQty,
                        -- NULL AS minL,
                        -- NULL AS maxL,
                        -- SUM(n.xPWgt) AS xWeight,
                        -- w.xLevel, 0 as rMach_Id
                        -- FROM lt_sum_remove62 (NOLOCK) AS m
                        -- INNER JOIN lt_sum_remove62_card (NOLOCK) AS n ON m.sid = n.mid
                        -- INNER JOIN pt_card (NOLOCK) AS c ON n.rCard_ID = c.xCard
                        -- INNER JOIN pt_process AS pc ON c.rProc_ID = pc.sID
                        -- INNER JOIN pt_prod (NOLOCK) AS p ON m.rPO_ID = p.sID
                        -- LEFT JOIN pt_prod_working AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
                        -- WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                        -- AND p.xDate > '2024-01-01'
                        -- GROUP BY n.rCard_ID / 100000, pc.rWork_ID, w.xLevel

                        -- UNION ALL
                        -- -- 织 机 返 回 --KNIT RETURN TO QC
                        -- SELECT
                        -- n.rCard_ID / 100000 AS xCardK,
                        -- pc.rWork_ID,
                        -- 0 AS xMQty,
                        -- 0 as xIQty,
                        -- 0 AS xKQty,
                        -- 0 AS xQQty,
                        -- SUM(n.xQty) AS xKRQty,
                        -- 0 AS xQQty,
                        -- NULL AS minL,
                        -- NULL AS maxL,
                        -- SUM(n.xPWgt) AS xWeight,
                        -- w.xLevel,
                        -- 0 as rMach_Id
                        -- FROM lt_sum_remove61 (NOLOCK) AS m
                        -- INNER JOIN lt_sum_remove61_card (NOLOCK) AS n ON m.sid = n.mid
                        -- INNER JOIN pt_card (NOLOCK) AS c ON n.rCard_ID = c.xCard
                        -- INNER JOIN pt_process AS pc ON c.rProc_ID = pc.sID
                        -- INNER JOIN pt_prod (NOLOCK) AS p ON m.rPO_ID = p.sID
                        -- LEFT JOIN pt_prod_working AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
                        -- WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                        -- AND (m.rSDept_ID = 10125)
                        -- AND p.xDate > '2024-01-01'
                        -- GROUP BY n.rCard_ID / 100000, pc.rWork_ID, w.xLevel
                        ) AS m
                        GROUP BY m.xCardK, m.rWork_ID, minL, maxL, m.xLevel
                        ) AS v
                        INNER JOIN pt_cardK (NOLOCK) AS k ON v.xCardK = k.sID
                        GROUP BY k.rPO_ID, k.rMColor_ID, k.xMVat, k.xSize, k.xTag % 1000, v.rWork_ID, v.xLevel
                        ) AS x
                        INNER JOIN pt_prod (NOLOCK) AS p ON x.rPO_ID = p.sID
                        INNER JOIN et_style_mcolor AS c ON x.rMColor_ID = c.sID
                        INNER JOIN zt_working AS w ON x.rWork_ID = w.sID
                        INNER JOIN et_style AS s ON p.rStyle_ID = s.sId
                        INNER JOIN zt_customer AS cr ON s.rCust_Id = cr.sID
                        left join zt_machine(nolock) as m on x.rMach_Id=m.sId
                        where x.xMQty > 0
                        ORDER BY p.xPO,c.xMColor,x.xMVat,x.xGroup,x.xSize, CASE WHEN x.xLevel <= 2000 THEN 0
                            ELSE 3
                            -- CASE
                            -- WHEN w.xName IN ('Plaket L&R') THEN 1
                            -- WHEN w.xName IN ('Plaket Kanan','Plaket Kiri') THEN 2
                            -- ELSE 3 END
                            END,w.xName;
                            END
                            ELSE --SUMMARY
                            BEGIN
                            SELECT
                            cr.xSymbol,
                            p.xPO,
                            x.xLINE,
                            w.xName AS xProcess,
                            CASE WHEN x.xLevel <=2000 THEN 3
                            ELSE
                            CASE
                            WHEN w.xName IN ('Plaket L&R') THEN 2
                            WHEN w.xName IN ('Plaket Kanan','Plaket Kiri') THEN 1
                            ELSE 0 END
                            END AS isPrimary,
                            x.xMQty,
                            x.xKQty,
                            x.xMQty - x.xKQty AS xCQty
                            FROM (
                            SELECT
                            w.rPO_ID,
                            CASE WHEN w.minL <> w.maxL THEN w.minL + ',' + w.maxL ELSE w.maxL END AS xLINE,
                            w.rWork_ID,
                            SUM(w.xMQty) AS xMQty,
                            SUM(w.xKQty) AS xKQty,
                            SUM(w.xQQty) AS xQQty,
                            SUM(w.xKRQty) AS xKRQty,
                            SUM(w.xQRQty) AS xQRQty,
                            w.xLevel
                            FROM (
                            SELECT
                            k.rPO_ID,
                            MIN(v.xLINE) AS minL,
                            MAX(v.xLINE) AS maxL,
                            v.rWork_ID,
                            SUM(v.xMQty) AS xMQty,
                            SUM(v.xKQty) AS xKQty,
                            SUM(v.xQQty) AS xQQty,
                            SUM(v.xKRQty) AS xKRQty,
                            SUM(v.xQRQty) AS xQRQty,
                            SUM(xWeight) AS xWeight,
                            v.xLevel
                            FROM (
                            SELECT
                            m.xCardK,
                            m.rWork_ID,
                            max(m.xLINE) as xLINE,
                            MAX(m.xFDate) AS xFDate,
                            SUM(m.xMQty) AS xMQty,
                            SUM(m.xKQty) AS xKQty,
                            SUM(m.xQQty) AS xQQty,
                            SUM(m.xKRQty) AS xKRQty,
                            SUM(m.xQRQty) AS xQRQty,
                            SUM(xWeight) AS xWeight,
                            m.xLevel
                            FROM (
                            -- 发 织
                            SELECT
                            c.xCard / 100000 AS xCardK,
                            pc.rWork_ID,
                            pc.xFDate,
                            SUM(c.xQty) AS xMQty,
                            0 AS xKQty,
                            0 AS xQQty,
                            0 AS xKRQty,
                            0 AS xQRQty,
                            NULL AS xLINE,
                            NULL AS xWeight,
                            w.xLevel
                            FROM pt_card (NOLOCK) AS c
                            INNER JOIN pt_process AS pc ON c.rProc_ID = pc.sID
                            INNER JOIN pt_prod (NOLOCK) AS p ON c.rPO_ID = p.sID
                            LEFT JOIN pt_prod_working AS w ON p.sID = w.mID AND pc.rWork_ID = w.rWork_ID
                            WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                            AND p.xPO <> '2059-2403A'
                                AND ISNULL(c.xAddType, 0) <> 11
                                    AND p.xDate > '2024-01-01'
                                    GROUP BY c.xCard / 100000, pc.rWork_ID, pc.xFDate, w.xLevel

                                    UNION ALL
                                    -- 织 机
                                    SELECT
                                    u.xCardK,
                                    u.rWork_ID,
                                    NULL,
                                    0 AS xMQty,
                                    SUM(u.xQty) AS xKQty,
                                    0 AS xQQty,
                                    0 AS xKRQty,
                                    0 AS xQRQty,
                                    u.xLINE,
                                    SUM(xWeight) AS xWeight,
                                    u.xLevel
                                    FROM (
                                    SELECT
                                    n.rCard_ID / 100000 AS xCardK,
                                    n.rWork_ID,
                                    SUM(n.xQty) AS xQty,
                                    (REPLACE(h.xArea, 'LINE ', '')) AS xLINE,
                                    SUM(n.xPWgt) AS xWeight,
                                    w.xLevel
                                    FROM lt_sum_receive61 AS m
                                    INNER JOIN lt_sum_receive61_card AS n ON m.sid = n.mid
                                    INNER JOIN pt_prod (NOLOCK) AS p ON m.rPO_ID = p.sID
                                    LEFT JOIN pt_prod_working AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
                                    LEFT JOIN zt_machine (NOLOCK) AS h ON n.rMach_Id = h.sId
                                    WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                                    AND p.xPO <> '2059-2403A'
                                        AND p.xDate > '2024-01-01'
                                        GROUP BY n.rCard_ID / 100000, n.rWork_ID, w.xLevel,h.xArea

                                        UNION ALL
                                        SELECT
                                        n.rCard_ID / 100000 AS xCardK,
                                        n.rWork_ID,
                                        SUM(n.xQty) AS xQty,
                                        '03' AS xLINE,
                                        SUM(n.xPWgt) AS xWeight,
                                        w.xLevel
                                        FROM ot_sum_receive AS m
                                        INNER JOIN ot_sum_receive_card AS n ON m.sid = n.mid
                                        INNER JOIN pt_prod (NOLOCK) AS p ON m.rPO_ID = p.sID
                                        LEFT JOIN pt_prod_working AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
                                        WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                                        AND p.xPO <> '2059-2403A'
                                            AND p.xDate > '2024-01-01'
                                            AND m.xExtType = 1
                                            GROUP BY n.rCard_ID / 100000, n.rWork_ID, w.xLevel
                                            ) AS u
                                            GROUP BY u.xCardK, u.rWork_ID, u.xLevel, u.xLINE

                                            UNION ALL
                                            -- 查 片
                                            SELECT
                                            n.rCard_ID / 100000 AS xCardK,
                                            w.rCardWork_ID1 AS rWork_ID,
                                            NULL,
                                            0 AS xMQty,
                                            0 AS xKQty,
                                            SUM(n.xQty) AS xQQty,
                                            0 AS xKRQty,
                                            0 AS xQRQty,
                                            NULL AS xLINE,
                                            SUM(n.xPWgt) AS xWeight,
                                            w.xLevel
                                            FROM lt_sum_receive62 AS m
                                            INNER JOIN lt_sum_receive62_card AS n ON m.sid = n.mid
                                            INNER JOIN pt_prod (NOLOCK) AS p ON m.rPO_ID = p.sID
                                            INNER JOIN pt_prod_working AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
                                            INNER JOIN zt_working AS pw ON w.rCardWork_ID1 = pw.sID
                                            INNER JOIN zt_working AS sw ON n.rWork_ID = sw.sID
                                            WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                                            AND p.xPO <> '2059-2403A'
                                                AND 'QC ' + pw.xName = sw.xName
                                                AND p.xDate > '2024-01-01'
                                                AND w.xIsRework = 0
                                                GROUP BY n.rCard_ID / 100000, w.rCardWork_ID1, w.xLevel

                                                UNION ALL
                                                -- 查 片 返 工
                                                SELECT
                                                n.rCard_ID / 100000 AS xCardK,
                                                pc.rWork_ID,
                                                NULL,
                                                0 AS xMQty,
                                                0 AS xKQty,
                                                0 AS xQQty,
                                                0 AS xKRQty,
                                                SUM(CASE WHEN m.rSDept_ID IN (10118, 10119) THEN n.xQty ELSE 0 END) AS xQRQty,
                                                NULL AS xLINE,
                                                SUM(n.xPWgt) AS xWeight,
                                                w.xLevel
                                                FROM lt_sum_remove62 AS m
                                                INNER JOIN lt_sum_remove62_card AS n ON m.sid = n.mid
                                                INNER JOIN pt_card (NOLOCK) AS c ON n.rCard_ID = c.xCard
                                                INNER JOIN pt_process AS pc ON c.rProc_ID = pc.sID
                                                INNER JOIN pt_prod (NOLOCK) AS p ON m.rPO_ID = p.sID
                                                LEFT JOIN pt_prod_working AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
                                                WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                                                AND p.xPO <> '2059-2403A'
                                                    AND p.xDate > '2024-01-01'
                                                    GROUP BY n.rCard_ID / 100000, pc.rWork_ID, w.xLevel

                                                    UNION ALL
                                                    -- 织 机 返 回
                                                    SELECT
                                                    n.rCard_ID / 100000 AS xCardK,
                                                    pc.rWork_ID,
                                                    NULL,
                                                    0 AS xMQty,
                                                    0 AS xKQty,
                                                    0 AS xQQty,
                                                    SUM(n.xQty) AS xKRQty,
                                                    0 AS xQQty,
                                                    NULL AS xLINE,
                                                    SUM(n.xPWgt) AS xWeight,
                                                    w.xLevel
                                                    FROM lt_sum_remove61 AS m
                                                    INNER JOIN lt_sum_remove61_card AS n ON m.sid = n.mid
                                                    INNER JOIN pt_card (NOLOCK) AS c ON n.rCard_ID = c.xCard
                                                    INNER JOIN pt_process AS pc ON c.rProc_ID = pc.sID
                                                    INNER JOIN pt_prod (NOLOCK) AS p ON m.rPO_ID = p.sID
                                                    LEFT JOIN pt_prod_working AS w ON p.sID = w.mID AND n.rWork_ID = w.rWork_ID
                                                    WHERE (p.xIsdone = 0 AND p.xPO LIKE '%' + @pPO + '%')
                                                    AND p.xPO <> '2059-2403A'
                                                        AND (m.rSDept_ID = 10125)
                                                        AND p.xDate > '2024-01-01'
                                                        GROUP BY n.rCard_ID / 100000, pc.rWork_ID, w.xLevel
                                                        ) AS m
                                                        GROUP BY m.xCardK, m.rWork_ID, m.xLevel
                                                        ) AS v
                                                        INNER JOIN pt_cardK (NOLOCK) AS k ON v.xCardK = k.sID
                                                        GROUP BY k.rPO_ID, v.rWork_ID, v.xLevel
                                                        ) as w
                                                        GROUP BY w.rPO_ID, w.minL,w.maxL, w.rWork_ID, w.xLevel
                                                        ) AS x
                                                        INNER JOIN pt_prod (NOLOCK) AS p ON x.rPO_ID = p.sID
                                                        INNER JOIN zt_working AS w ON x.rWork_ID = w.sID
                                                        INNER JOIN et_style AS s ON p.rStyle_ID = s.sId
                                                        INNER JOIN zt_customer AS cr ON s.rCust_Id = cr.sID
                                                        where x.xMQty > 0
                                                        ORDER BY p.xPO, CASE WHEN x.xLevel <= 2000 THEN 0
                                                            ELSE
                                                            CASE
                                                            WHEN w.xName IN ('Plaket L&R') THEN 1
                                                            WHEN w.xName IN ('Plaket Kanan','Plaket Kiri') THEN 2
                                                            ELSE 3 END
                                                            END, w.xName
                                                            END;

                                                            END;
                                                            GO