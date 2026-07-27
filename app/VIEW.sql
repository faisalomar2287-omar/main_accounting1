create view items_vu as(
    select i.* ,
    (select name from stock where id = i.stock) as stock_name , 
	(select final_price from purchase_details where item_id = i.id and status !=2 	   order by id DESC limit 1) as last_price, 
	(select currency from currency where id = i.currency)as i_currency 
	from items as i)


 
select i.* ,(select name from stock where id = i.stock) as stock_name , (select final_price from purchase_details where item_id = i.id order by id DESC limit 1) as last_price from items as i



create view purchase_reciepts_vu as 
(SELECT pr.id,pr.descripition,amount,pr.type,date_meladi,date_shamsi,companey_id,co.name,co.currency, 
(select currency from currency where id = co.currency) as cur_name, 
(select name from employees where id = pr.dakhl) as dakhl ,
(select amount_from from transactions where r_id = pr.id and type = 'pr') as amount_from,
(select transactions.from from transactions where r_id = pr.id and type = 'pr') as cur_from
FROM purchase_reciepts as pr
LEFT JOIN companies as co on(companey_id=co.id))



create view purchase_list_vu as(
SELECT p.id,`bill_id`,p.date_meladi,p.date_shamsi,companey_id, p.status,
(select name from companies where id=p.companey_id) as name,
(select currency from companies where id=p.companey_id) as currency, 
IFNULL(((select sum(amount*final_price) from purchase_details as pd where pd.pid=p.id)),0) as total , 
IFNULL((select sum(amount) from purchase_reciepts where type = 'raft' and pid= p.id),0) as raft, 
IFNULL(((select count(id) from purchase_details as pd where pd.pid=p.id)),0) as quantity 
FROM purchase as p)



create view compnies_bal_vu as( 
select id , name , description , phone , IFNULL(initial_belance,0) as initial_belance,currency , 
   (select currency from currency where id = c.currency) as cur_name, 
   IFNULL((select sum(total) from purchase_list_vu where companey_id = c.id and (status = 0 or status = 1)),0) as total ,
   IFNULL((select sum(total) from purchase_list_vu where companey_id = c.id and status = 2),0) as total_mostarad ,
   IFNULL((select sum(amount) from purchase_reciepts where type = 'raft' and companey_id = c.id),0) as raft, 
   IFNULL((select sum(amount) from purchase_reciepts where type = 'amad' and companey_id = c.id),0) as amad,
   IFNULL((select sum(amount) from company_expans where company = c.id),0) as c_masraf
   from companies as c)



create view reciepts_vu as (SELECT r.id,r.description,r.amount,r.type,
r.date,r.shamsi_date ,r.dakhl, cu.id as customer_id, cu.name, cu.hide_customer, 
(select name from employees where id = r.dakhl) as dakhl_name ,
(select fname from employees where id = r.dakhl) as cur_id , 
(select transactions.for from transactions where r_id = r.id and type = 're') as dakhl_mahadil,
(select transactions.amount_for from transactions where r_id = r.id and type = 're') as amount_mahadil
FROM receipts as r LEFT JOIN customers as cu on(customer=cu.id));







CREATE VIEW report_last_from_company_vu  
(id, date_meladi, date_shamsi, companey_id, total, description, type) as
select 
BINARY  ce.id as id, 
BINARY  ce.date as date_meladi, 
BINARY  ce.date as date_shamsi, 
BINARY  ce.company as companey_id, 
BINARY  ce.amount as total, 
BINARY  ce.bill_id as description, 
BINARY  ce.type as type
from company_expans as ce
union all 

select 
pl.id AS id, 
pl.date_meladi AS date_meladi, 
pl.date_shamsi AS date_shamsi, 
pl.companey_id AS companey_id, 
pl.total AS total, 
pl.bill_id AS description, 
pl.status AS type 
from purchase_list_vu as pl 
union all 

select 
pr.id AS id, 
pr.date_meladi AS date_meladi, 
pr.date_shamsi AS date_shamsi, 
pr.companey_id AS companey_id, 
pr.amount AS total, 
pr.descripition AS description, 
pr.type AS type
from purchase_reciepts as pr





























create view order_details_list_vu as (SELECT od.id,o_id,item_id,od.amount,od.amount1, m.amount1 as amount2,  od.price,name,od.discount as discount,od.buy_price 
FROM order_details as od 
LEFT JOIN items as m on(od.item_id=m.id) 
LEFT JOIN orders as o on(o.id = od.o_id))


-- create view order_vu as(
-- select id, customers_id, date,date_shamsi,description, total_general_discount,visitor,status,bill_id, extra_price, file, print,
--     (select name from employees where id = o.visitor) as dakhl, 
--     (select fname from employees where id = o.visitor) as cur_id,
--     (select name from customers where id =o.customers_id) as cust_name , 
--     (select hide_customer from customers where id =o.customers_id) as hide_customer , 
--     (select sum(amount*price) from order_details where o_id = o.id) as total ,
--     (select sum(amount*cust_kameshan) from order_details where o_id = o.id) as total_cust_kameshan ,
--     (select sum(amount*price/100*c_discount) from order_details where o_id=o.id) as total_c_discount, 
--     (SELECT sum(amount*buy_price) from order_details where o_id = o.id) as total_tamam,
--     (select sum((amount*price*discount)/100)from order_details where o_id=o.id) as total_discount, 
--     IFNULL((select amount from receipts where oid = o.id and type = 0),0) as receipt,
--     IFNULL((select amount from receipts where oid = o.id and type = 2),0) as expan,
--     (SELECT COUNT(id) from order_details where o_id = o.id) as tot_count,
--     taim_daqiq
--     from orders as o);


CREATE VIEW order_vu AS
SELECT 
    o.id, 
    o.customers_id, 
    o.date,
    o.date_shamsi,
    o.description, 
    o.total_general_discount,
    o.visitor, 
    o.status,
    o.bill_id, 
    o.extra_price, 
    o.file, 
    o.print,
    e.name AS dakhl, 
    e.fname AS cur_id,
    c.name AS cust_name, 
    c.hide_customer,
    COALESCE(od.total_amount, 0) AS total,
    COALESCE(od.total_cust_kameshan, 0) AS total_cust_kameshan,
    COALESCE(od.total_c_discount, 0) AS total_c_discount,
    COALESCE(od.total_buy_price, 0) AS total_tamam,
    COALESCE(od.total_discount, 0) AS total_discount,
    COALESCE(od.item_count, 0) AS tot_count,
    COALESCE(r.receipt_amount, 0) AS receipt,
    COALESCE(r.expan_amount, 0) AS expan,
    o.taim_daqiq
FROM orders o
LEFT JOIN employees e ON o.visitor = e.id
LEFT JOIN customers c ON o.customers_id = c.id
LEFT JOIN (
    SELECT 
        o_id,
        SUM(amount * price) AS total_amount,
        SUM(amount * cust_kameshan) AS total_cust_kameshan,
        SUM(amount * price / 100 * c_discount) AS total_c_discount,
        SUM(amount * buy_price) AS total_buy_price,
        SUM((amount * price * discount) / 100) AS total_discount,
        COUNT(id) AS item_count
    FROM order_details
    GROUP BY o_id
) od ON o.id = od.o_id
LEFT JOIN (
    SELECT 
        oid,
        SUM(CASE WHEN type = 0 THEN amount ELSE 0 END) AS receipt_amount,
        SUM(CASE WHEN type = 2 THEN amount ELSE 0 END) AS expan_amount
    FROM receipts
    GROUP BY oid
) r ON o.id = r.oid;




create view purchase_details_list_vu as (SELECT od.id,pid,item_id,od.amount,od.price,od.discount,od.final_price,od.expire_date,od.price_tamam,name, i.type as type
FROM purchase_details as od 
LEFT JOIN items as i on(od.item_id=i.id) 
LEFT JOIN purchase as o on(o.id = od.pid))



CREATE VIEW customer_bal_vu AS
SELECT 
    c.id,
    c.name,
    c.description,
    c.phone,
    c.location,
    c.initial_belance,
    c.type,
    c.visitor,
    c.date,
    c.fesadi_pardakht,
    c.hide_customer,
    IFNULL((SELECT SUM(total - total_c_discount + extra_price) 
            FROM order_vu 
            WHERE customers_id = c.id AND (status = 0 OR status = 1)), 0) AS total,
    IFNULL((SELECT SUM(total - total_c_discount + extra_price) 
            FROM order_vu 
            WHERE customers_id = c.id AND status = 2), 0) AS total_mostaradi,
    IFNULL((SELECT SUM(total - total_c_discount + extra_price) 
            FROM order_vu 
            WHERE customers_id = c.id AND status = 3), 0) AS total_kharid,
    IFNULL((SELECT SUM(amount) 
            FROM receipts 
            WHERE customer = c.id AND type = 0), 0) AS raft, 
    IFNULL((SELECT SUM(amount) 
            FROM receipts 
            WHERE customer = c.id AND type = 2), 0) AS amad,
    (SELECT name FROM employees WHERE id = c.visitor) AS visitor_name,
    (SELECT currency FROM currency WHERE id = c.type) AS cur_name
FROM customers AS c;


 
create view general_report_vu as(select 
od.id , o_id , item_id , od.amount , od.buy_price , od.price ,
o.customers_id , o.date  ,
i.name  , i.type as item_type
from order_details as od
LEFT JOIN orders as o on od.o_id = o.id
LEFT JOIN items as i on od.item_id = i.id)




CREATE VIEW report_last_vu AS 
SELECT 
    ov.id AS id,
    ov.date AS date,
    ov.date_shamsi AS date_shamsi,
    ov.customers_id AS name,  
    ov.total - ov.total_c_discount + ov.extra_price AS total,
    ov.total_cust_kameshan as kameshan,
    ov.description AS description,
    ov.bill_id AS bill_id,
    ov.status AS type,
    ov.taim_daqiq AS time_daqiq,
    '' as dakhl
FROM order_vu ov
UNION ALL
SELECT 
    r.id AS id,
    r.date AS date,
    r.shamsi_date AS date_shamsi,
    r.customer AS customer,  
    r.amount AS total,
    0 as kameshan,
    r.description AS description,
    '' AS bill_id,
    CASE 
        WHEN r.type > 0 THEN 'g'
        ELSE 'r'
    END AS type,
    r.time_daqiq AS time_daqiq,
    r.dakhl as dakhl
FROM receipts r;









create view dakhl_vu as(
select id,name,currency,description,initial_belance , 
(select currency from currency where id = d.currency) as cur_name
from dakhl as d)


create view items_report_for_orders as(
    SELECT od.id,od.o_id,od.item_id as oitemid, od.amount as amount, od.pesh_amount as pesh_amount, od.price as oprice, od.buy_price as obuy_price ,od.discount as odiscount,m.name,m.type,m.stock,o.customers_id,o.date,o.date_shamsi,o.visitor,o.description,o.status , 
    (select name from customers where id= o.customers_id)as cust_name,
    (select location from customers where id=o.customers_id)as cust_location
    FROM order_details as od 
    LEFT JOIN items as m on(od.item_id=m.id) 
    LEFT JOIN orders as o on(o.id = od.o_id))



create view items_report_for_puschases as(
SELECT pd.id,pd.pid,pd.item_id as pitemid, pd.amount as amount, pd.pesh_amount as pesh_amount, pd.price as pprice,pd.discount as pdiscount, pd.status,
		m.name,m.type,m.stock,
        p.companey_id,p.date_meladi,p.date_shamsi,p.bill_id,
        (select name from companies where id= p.companey_id)as comp_name,
        (select description from companies where id=p.companey_id)as comp_description
FROM purchase_details as pd 
LEFT JOIN items as m on(pd.item_id=m.id) 
LEFT JOIN purchase as p on(p.id = pd.pid))



create view transfar_items_vu as(select id, transfar_date , description, transfor_from,transfar_amount,transfar_for,item_id,(select name from items where id = transfar_items.item_id) as item_name from transfar_items)



create view general_items_vu
(table_id,item_id,amount, pesh_amount,price,buy_price,name,type,stock,comp_id,date_meladi,date_shamsi,
 bill_id,comp_name,comp_description,visitor,mamila_type)as
    
    select process_new_id,po.item_pokhta, po.amount, '0', '0','0', '', '', '', '', '', po.date, '', '', po.detail, '', 'p_out_new'
    from process_new as po
    union all

    select kh.process_new_id,process_detail.item_kham,
    process_detail.equality * kh.amount,
    '0', '0','0', '', '', '', '', '', kh.date, '', '', kh.detail, '', 'p_in_new'
    from process_new as kh
    join process_detail on kh.process_new_id=process_detail.process_new_id
    union all

    select pc.id,pc.item_id, pc.amount, '', '','0', '', '', '', '', '', pc.date, '', '', pc.description, '', 'p_in'
    from proccess as pc where type = 1
    union all
    
    select pc.id,pc.item_id, pc.amount, '', '','0', '', '', '', '', '', pc.date, '', '', pc.description, '', 'p_out'
    from proccess as pc where type = 2
    union all
    
    select p.pid,p.pitemid, p.amount, p.pesh_amount, p.pprice,'0',p.name,p.type,p.stock,p.companey_id,p.date_meladi,p.date_shamsi, p.bill_id,p.comp_name,p.comp_description,'0' as visitor,
    CASE
    	when p.status = 1 then 'pr'
    	when p.status = 0 then 'pr'
        when p.status = 2 then 'pr_m'
    END as mamila_type
    from `items_report_for_puschases` as p
    union all
    
    select o.o_id,o.oitemid, o.amount, o.pesh_amount, o.oprice,o.obuy_price,o.name,o.type,o.stock,o.customers_id,o.date,o.date_shamsi, o.o_id as bill_id, o.cust_name, o.description, o.visitor,o.status
    from `items_report_for_orders` as o
    union all 
    
    SELECT
    t.id,t.item_id,t.transfar_amount,'', '','0',t.item_name,'',t.transfor_from,'', t.transfar_date,t.transfar_date,'','',t.description,'','raft'
    from transfar_items_vu  as t
    union ALL
    
    SELECT
    ta.id,
    (select id from items where name=ta.item_name and stock = ta.transfar_for)as item_id,ta.transfar_amount,'','','0',ta.item_name,'',ta.transfar_for,'',ta.transfar_date,ta.transfar_date,'','',ta.description,'','amad'
    from transfar_items_vu as ta
    
    





create view dakhl_general_vu 
(description,date,date_shamsi,marja_id,amount,dakhl,marja_name,type)as
    select 
    r.description,r.date,r.shamsi_date,r.customer,r.amount,r.dakhl,
    (select name from customers where id = r.customer)as marja_name,'r_amad' as type
    from receipts as r where type = '0'
    union ALL
    select 
    r.description,r.date,r.shamsi_date,r.customer,r.amount,r.dakhl,
    (select name from customers where id = r.customer)as marja_name,'r_raft' as type
    from receipts as r where type = '2'
    union ALL
    select 
    l.description,l.date,l.date,'',l.amount,l.currency,'',l.type
    from lowmoney as l where type = 'poli'
    union ALL
    SELECT
    pr.descripition, pr.date_meladi,pr.date_shamsi,pr.companey_id,pr.amount,pr.dakhl,
    (select name from companies where id = pr.companey_id)as marja_name, pr.type
    from purchase_reciepts as pr
    union ALL
    SELECT
    ex.description, ex.date, ex.date,ex.cat_id,ex.amount, ex.dakhl, 
    (select name from categories  where id = ex.cat_id)as marja_name,'ex_raft' as type
    from expenditures_vu as ex where ex.type = 0 OR ex.type = 1 
    union ALL
    SELECT
    ex.description, ex.date, ex.date,ex.cat_id,ex.amount, ex.dakhl, 
    (select name from categories where id = ex.cat_id)as marja_name,'ex_amad' as type
    from expenditures_vu as ex where ex.type = 2
    union ALL
    select 
    emp.description ,emp.date,emp.date,emp.emp_id,emp.amount,emp.currency,
    (select name from employees where id=emp.emp_id)as marja_name, 'emp_raft' as type
    from emp_payments as emp
    union all
    select
    tran.rate,tran.date, tran.date_shamsi, tran.id, tran.amount_from,tran.from , 
    (select name from employees where id=tran.from)as marja_name, 'tran_raft' as type
    from transactions as tran
    union all
    select
    tran.rate, tran.date, tran.date_shamsi, tran.id, tran.amount_for, tran.for , 
    (select name from employees where id=tran.for)as marja_name, 'tran_amad' as type
    from transactions as tran
    union all
    select
    mash.description, mash.date, mash.date, mash.id, amount*price, mash.currency,
    name as marja_name, 'mashinary' as type
    from mashinary as mash;
    
    
    
    



create view lowmaney_vu as(
    select *,(select fname from employees where id =l.currency) as cur_name from lowmoney as l)



create view dakhl_money_vu as(
select id,name,fname,job,initial_belance,start_date,
    (select currency from currency where id = d.fname) as cur_name,
    (select sum(amount) from expenditures_vu where dakhl=d.id and (type = 0 OR type = 1)) as expan,
    (select sum(amount) from expenditures_vu where dakhl=d.id and type = 2 ) as hawaied,
    (select sum(amount) from purchase_reciepts where dakhl = d.id and type='amad')as purcb_amad,
    (select sum(amount) from purchase_reciepts where dakhl = d.id and type='raft')as purcb_raft,
    (select sum(amount) from receipts where dakhl = d.id and type=0)as rec_amad,
    (select sum(amount) from receipts where dakhl = d.id and type=2)as rec_raft,
    (select sum(amount_from) from transactions where transactions.from = d.id) as amount_kam,
    (select sum(amount_for) from transactions where transactions.for = d.id) as amount_zaiad,
    (select sum(amount) from lowmoney where currency = d.id  and type = 'poli') as lowmaney,
    (select sum(amount) from emp_payments where currency = d.id) as emp_payment
    from employees  as d where status = 1 or status = 3 order by id desc)


 
create view emp_belance_vu as(
    select `e`.`id` AS `id`,`e`.`name` AS `name`,`e`.`fname` AS `fname`,`e`.`status` AS `status`,`e`.`job` AS `job`,`e`.`start_date` AS `start_date`,`e`.`salary` AS `salary`,e.initial_belance,ifnull((select sum(`emp_salary`.`amount`) from `emp_salary` where (`emp_salary`.`emp_id` = `e`.`id`)),0) AS `total_salary`,ifnull((select sum(`emp_payments`.`amount`) from `emp_payments` where (`emp_payments`.`emp_id` = `e`.`id`)),0) AS `total_payment` from `employees` `e`)
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
     if($currency == 'افغانی'){
                
               $today =  date("Y-m-d");
                $farq = abs(strtotime($today) - strtotime($date));
                $roz = floor($farq / (60*60*24));
                $tadad_hafta = $roz/7;
                $meqdar_pardakhti_hafta = ($remain * $fesadi_pardakht)/100;
                $majmohi_pardakhti = $tadad_hafta * $meqdar_pardakhti_hafta;
                
                    if(($raft+$total_mostaradi) < $majmohi_pardakhti) {
                            $text = 'style = "color: black; background-color : red; "';
                        }else{
                            $text = 'style = "color: black;"';
                        }
                
            }elseif($currency == 'دالر'){
                $today =  date("Y-m-d");
                $farq = abs(strtotime($today) - strtotime($date));
                $roz = floor($farq / (60*60*24));
                $tadad_hafta = $roz/7;
                $meqdar_pardakhti_hafta = ($remain * $fesadi_pardakht)/100;
                $majmohi_pardakhti = $tadad_hafta * $meqdar_pardakhti_hafta;
                
                    if(($raft+$total_mostaradi) < $majmohi_pardakhti) {
                            $text = 'style = "color: green; background-color : red; "';
                        }else{
                            $text = 'style = "color: green;"';
                        }            }

 
