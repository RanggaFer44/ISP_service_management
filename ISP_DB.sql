create database ISP;
use ISP;

CREATE TABLE Service_Ticket (
Id int not null auto_increment primary key,
date_wo date,
branch text,
no_wo_client text,
type_wo text,
`client` text,
is_active integer,
teknisi text
);

insert into Service_Ticket 
values (
NULL,
'2026-03-30',
'Jakarta',
'1425345WRT',
'user',
'client',
1,
'TI'
);

INSERT INTO Service_Ticket (date_wo, branch, no_wo_client, type_wo, client, is_active, teknisi) VALUES
('2026-03-30', 'Jakarta', 'WO011', 'Installasi', 'name', 1, 'name'),
('2026-03-30', 'Bandung', 'WO012', 'Maintenance', 'name', 1, 'name'),
('2026-03-29', 'Surabaya', 'WO013', 'Monitoring', 'name', 0, 'name'),
('2026-03-29', 'Jakarta', 'WO014', 'Installasi', 'name', 1, 'name'),
('2026-03-28', 'Bandung', 'WO015', 'Survey', 'name', 1, 'name');

describe Service_Ticket;

select * from Service_Ticket;