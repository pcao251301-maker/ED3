<?php
final class ModuleRepository
{
    private PDO $db;
    private string $table;
    public function __construct(private array $module)
    {
        $this->db = Database::getInstance()->connection();
        $this->table = $module['table'];
    }
    public function all(): array
    {
        return array_map(fn($r)=>new ModuleRecord($r), $this->db->query("SELECT * FROM `{$this->table}` ORDER BY id")->fetchAll());
    }
    public function find(int $id): ?ModuleRecord
    {
        $q=$this->db->prepare("SELECT * FROM `{$this->table}` WHERE id=?"); $q->execute([$id]);
        $r=$q->fetch(); return $r ? new ModuleRecord($r) : null;
    }
    public function save(ModuleRecord $record): int
    {
        $values=array_intersect_key($record->values(), $this->module['fields']);
        $cols=array_keys($values);
        if ($record->id()) {
            $sets=implode(',', array_map(fn($c)=>"`$c`=?", $cols));
            $q=$this->db->prepare("UPDATE `{$this->table}` SET $sets WHERE id=?");
            $q->execute([...array_values($values), $record->id()]);
            return $record->id();
        }
        $names=implode(',',array_map(fn($c)=>"`$c`",$cols));
        $marks=implode(',',array_fill(0,count($cols),'?'));
        $q=$this->db->prepare("INSERT INTO `{$this->table}` ($names) VALUES ($marks)");
        $q->execute(array_values($values)); return (int)$this->db->lastInsertId();
    }
    public function delete(int $id): void
    {
        $q=$this->db->prepare("DELETE FROM `{$this->table}` WHERE id=?"); $q->execute([$id]);
    }
    public function seasons(): array { return $this->db->query('SELECT id,name FROM season ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR); }
}
