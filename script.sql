crear database bocanegra;
usar bocanegra;
crear tabla usuarios (
    id int auto_increment primary key,
    nombre varchar(100) not null,
    email varchar(100) not null
);
insert into usuarios (nombre, email) values
('Juan Perez', 'mariaines@gmail.com');
insert into usuarios (nombre, email) values
('Maria Ines', 'juanperez@gmail.com');
create procedure GetAllUsers()
begin
    select * from usuarios;
end;
create procedure GetUserById(
    in p_id int
)
begin
    select * from usuarios where id = p_id;
end;
create procedure insertUser(
    in p_nombre varchar(100),
    in p_email varchar(100)
)
begin
    if not exists (select * from usuarios where email = p_email) then
        insert into usuarios (nombre, email) values (p_nombre, p_email);
    else 
        select 'User with this email already exists.' as Message;
    end if;
