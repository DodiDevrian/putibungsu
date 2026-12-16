<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
abstract class CI_DB_query_builder extends CI_DB_driver {
	protected function _quote_val($v) {
		if ($v === NULL) {
			return 'NULL';
		}
		if (is_bool($v)) {
			return $v ? '1' : '0';
		}
		if (is_int($v) || is_float($v)) {
			return (string)$v;
		}
		return "'" . $this->escape_str((string)$v) . "'";
	}
	protected $qb_select = array();
	protected $qb_from = array();
	protected $qb_join = array();
	protected $qb_where = array();
	protected $qb_groupby = array();
	protected $qb_orderby = array();
	protected $qb_limit = FALSE;
	protected $qb_offset = FALSE;

	public function select($select = '*', $escape = NULL) {
		$this->qb_select[] = $select;
		return $this;
	}

	public function from($from) {
		$this->qb_from[] = $from;
		return $this;
	}

	public function join($table, $cond, $type = '') {
		$join_type = trim(strtoupper($type));
		$prefix = (!empty($join_type)) ? $join_type . ' JOIN ' : 'JOIN ';
		$this->qb_join[] = $prefix . $table . ' ON ' . $cond;
		return $this;
	}

	public function where($key, $value = NULL, $escape = NULL) {
		if (is_array($key)) {
			foreach ($key as $k => $v) {
				$this->qb_where[] = "`" . $k . "` = " . $this->_quote_val($v);
			}
		} else if ($value === NULL) {
			$this->qb_where[] = $key;
		} else {
			// Check if key contains an operator like !=, <=, >=, <, >
			if (preg_match('/([a-zA-Z0-9_\.]+)\s*(!=|<=|>=|<|>)/', $key, $m)) {
				$col = $m[1];
				$op = $m[2];
				$v_escaped = $this->_quote_val($value);
				$this->qb_where[] = $col . " " . $op . " " . $v_escaped;
			} else {
				$v_escaped = $this->_quote_val($value);
				$this->qb_where[] = (strpos($key, '.') !== false ? $key : "`" . $key . "`") . " = " . $v_escaped;
			}
		}
		return $this;
	}

	public function like($field, $match = '', $side = 'both') {
		$escaped = $this->escape_str((string)$match, TRUE);
		$term = ($side === 'before') ? "%$escaped" : (($side === 'after') ? "$escaped%" : "%$escaped%");
		$col = (strpos($field, '.') !== false) ? $field : "`$field`";
		$this->qb_where[] = "$col LIKE '$term'";
		return $this;
	}

	public function or_like($field, $match = '', $side = 'both') {
		$escaped = $this->escape_str((string)$match, TRUE);
		$term = ($side === 'before') ? "%$escaped" : (($side === 'after') ? "$escaped%" : "%$escaped%");
		$col = (strpos($field, '.') !== false) ? $field : "`$field`";
		if (!empty($this->qb_where)) {
			$last_idx = count($this->qb_where) - 1;
			$this->qb_where[$last_idx] .= " OR $col LIKE '$term'";
		} else {
			$this->qb_where[] = "$col LIKE '$term'";
		}
		return $this;
	}

	public function group_start() {
		$this->qb_where[] = "(";
		return $this;
	}

	public function group_end() {
		$this->qb_where[] = ")";
		return $this;
	}

	public function group_by($by) {
		$this->qb_groupby[] = $by;
		return $this;
	}

	public function order_by($orderby, $direction = '', $escape = NULL) {
		$this->qb_orderby[] = $orderby . ' ' . $direction;
		return $this;
	}

	public function limit($value, $offset = 0) {
		$this->qb_limit = (int)$value;
		if ($offset) {
			$this->qb_offset = (int)$offset;
		}
		return $this;
	}

	public function get($table = '', $limit = NULL, $offset = NULL) {
		if ($table !== '') {
			$this->from($table);
		}
		if ($limit !== NULL) {
			$this->limit($limit, $offset ?: 0);
		}
		return $this->_compile_select();
	}

	protected function _compile_select() {
		$table = isset($this->qb_from[0]) ? $this->qb_from[0] : '';
		$sql = "SELECT " . implode(', ', $this->qb_select ? $this->qb_select : array('*')) . " FROM " . (strpos($table, '`') !== false ? $table : "`" . $table . "`");

		if (!empty($this->qb_join)) {
			$sql .= " " . implode(' ', $this->qb_join);
		}

		if (!empty($this->qb_where)) {
			$where_str = '';
			foreach ($this->qb_where as $idx => $part) {
				if ($part === '(') {
					$where_str .= ($where_str !== '' ? ' AND (' : '(');
				} else if ($part === ')') {
					$where_str .= ')';
				} else {
					if ($where_str !== '' && substr($where_str, -1) !== '(') {
						$where_str .= ' AND ' . $part;
					} else {
						$where_str .= $part;
					}
				}
			}
			$sql .= " WHERE " . $where_str;
		}

		if (!empty($this->qb_groupby)) {
			$sql .= " GROUP BY " . implode(', ', $this->qb_groupby);
		}

		if (!empty($this->qb_orderby)) {
			$sql .= " ORDER BY " . implode(', ', $this->qb_orderby);
		}

		if ($this->qb_limit !== FALSE) {
			$sql .= " LIMIT " . (int)$this->qb_limit;
			if ($this->qb_offset !== FALSE) {
				$sql .= " OFFSET " . (int)$this->qb_offset;
			}
		}

		// Reset query builder arrays
		$this->qb_select = array();
		$this->qb_from = array();
		$this->qb_join = array();
		$this->qb_where = array();
		$this->qb_groupby = array();
		$this->qb_orderby = array();
		$this->qb_limit = FALSE;
		$this->qb_offset = FALSE;

		return $this->query($sql);
	}

	public function insert($table = '', $set = NULL, $escape = NULL) {
		if ($set !== NULL) {
			$keys = array_keys($set);
			$vals = array_values($set);
			$self = $this;
			$escaped_vals = array_map(function($v) use ($self) {
				return $self->_quote_val($v);
			}, $vals);
			$sql = "INSERT INTO `" . $table . "` (`" . implode('`, `', $keys) . "`) VALUES (" . implode(', ', $escaped_vals) . ")";
			return $this->query($sql);
		}
		return FALSE;
	}

	public function insert_id() {
		return ($this->conn_id) ? mysqli_insert_id($this->conn_id) : 0;
	}

	public function update($table = '', $set = NULL, $where = NULL, $limit = NULL) {
		if ($where !== NULL) {
			$this->where($where);
		}
		$set_clause = array();
		foreach ($set as $k => $v) {
			$set_clause[] = "`" . $k . "` = " . $this->_quote_val($v);
		}
		$sql = "UPDATE `" . $table . "` SET " . implode(', ', $set_clause);
		if (!empty($this->qb_where)) {
			$sql .= " WHERE " . implode(' AND ', $this->qb_where);
		}
		$this->qb_where = array();
		return $this->query($sql);
	}

	public function delete($table = '', $where = '', $limit = NULL, $reset_data = TRUE) {
		if ($where !== '') {
			$this->where($where);
		}
		$sql = "DELETE FROM `" . $table . "`";
		if (!empty($this->qb_where)) {
			$sql .= " WHERE " . implode(' AND ', $this->qb_where);
		}
		$this->qb_where = array();
		return $this->query($sql);
	}

	public function count_all_results($table = '', $reset = TRUE) {
		if ($table !== '') {
			$this->from($table);
		}
		$res = $this->_compile_select();
		return $res ? $res->num_rows() : 0;
	}

	public function count_all($table = '') {
		$res = $this->query("SELECT COUNT(*) as numrows FROM `" . $table . "`");
		if ($res) {
			$rows = $res->result_array();
			return isset($rows[0]['numrows']) ? (int)$rows[0]['numrows'] : 0;
		}
		return 0;
	}

	public function escape_str($str, $like = FALSE) {
		if (is_array($str)) {
			foreach ($str as $key => $val) {
				$str[$key] = $this->escape_str($val, $like);
			}
			return $str;
		}
		$str = (string)$str;
		$escaped = ($this->conn_id) ? mysqli_real_escape_string($this->conn_id, $str) : addslashes($str);
		if ($like) {
			$escaped = addcslashes($escaped, '%_');
		}
		return $escaped;
	}
}
