<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Twin of filter_archlab/engine/install.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_archlab\local\engine;

/**
 * A computer changed by short commands, and assertions about the state it ends in. The state is arrays of the shape the
 * JavaScript engine uses; both are tested with tests/fixtures/install-vectors.json.
 *
 * The computers, systems and settings are read from data/install.json, which is written from the JavaScript engine.
 *
 * @package    qtype_archlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class install {
    /** Most commands of one answer. */
    public const MAX_COMMANDS = 200;

    /** Most characters of one command. */
    public const MAX_LINE = 100;

    /** Most commands a scene runs before the student starts. */
    public const MAX_SETUP = 100;

    /** Most assertions of a spec. */
    public const MAX_CHECKS = 40;

    /** The file systems. */
    private const FILE_SYSTEMS = ['esp', 'ntfs', 'ext4', 'fat32', 'exfat', 'swap'];

    /** The partition tables. */
    private const TABLES = ['gpt', 'mbr'];

    /** On and off. */
    private const SWITCHES = ['on', 'off'];

    /** The types of account. */
    private const ACCOUNT_TYPES = ['admin', 'standard'];

    /** What can be done with a driver. */
    private const DRIVER_ACTIONS = ['install', 'update', 'rollback', 'disable', 'enable'];

    /** The pattern of a partition or image name. */
    private const LABEL = '/^[a-z][a-z0-9_]{0,15}$/D';

    /** The pattern of a user or group name. */
    private const NAME = '/^[a-z][a-z0-9_-]{0,19}$/D';

    /** The pattern of a password. */
    private const PASSWORD = '/^[\x21-\x3a\x3c-\x7e]{1,32}$/D';

    /** The kinds of assertion and the kinds of their arguments. */
    private const CHECKS = [
        'table' => ['disk', self::TABLES],
        'partcount' => ['disk', 'num'],
        'haspart' => ['disk', self::FILE_SYSTEMS, 'num'],
        'esp' => ['disk'],
        'swap' => ['num'],
        'free' => ['disk', 'num'],
        'fs' => ['label', self::FILE_SYSTEMS],
        'size' => ['label', 'num', 'num'],
        'mounted' => ['os', 'label', 'word'],
        'kept' => ['label'],
        'gone' => ['label'],
        'installed' => ['os'],
        'notinstalled' => ['os'],
        'oscount' => ['num'],
        'ossize' => ['os', 'num'],
        'osdisk' => ['os', 'disk'],
        'ospart' => ['os', 'label'],
        'level' => ['os', 'num'],
        'bootentry' => ['os'],
        'bootdefault' => ['os'],
        'manager' => [['osw', 'osl']],
        'fwmode' => [['uefi', 'legacy']],
        'secureboot' => [self::SWITCHES],
        'bootfirst' => [['disk', 'usb']],
        'fwversion' => ['num'],
        'name' => ['os', 'word'],
        'language' => ['os', 'word'],
        'timezone' => ['os', 'word'],
        'autotime' => ['os', 'word'],
        'resolution' => ['os', 'word'],
        'scale' => ['os', 'word'],
        'netprofile' => ['os', 'word'],
        'dhcp' => ['os', 'word'],
        'ip' => ['os', 'word'],
        'mask' => ['os', 'word'],
        'gateway' => ['os', 'word'],
        'dns' => ['os', 'word'],
        'firewall' => ['os', 'word'],
        'sleep' => ['os', 'word'],
        'user' => ['os', 'word'],
        'nouser' => ['os', 'word'],
        'usertype' => ['os', 'word', self::ACCOUNT_TYPES],
        'userdisabled' => ['os', 'word'],
        'userenabled' => ['os', 'word'],
        'haspassword' => ['os', 'word'],
        'group' => ['os', 'word'],
        'nogroup' => ['os', 'word'],
        'member' => ['os', 'word', 'word'],
        'notmember' => ['os', 'word', 'word'],
        'minlength' => ['os', 'num'],
        'complexity' => ['os', self::SWITCHES],
        'lockout' => ['os', 'num'],
        'maxage' => ['os', 'num'],
        'screenlock' => ['os', 'num'],
        'device' => ['os', 'word'],
        'deviceoff' => ['os', 'word'],
        'driver' => ['os', 'word', 'num'],
        'image' => ['word'],
        'backup' => ['label', 'label'],
        'safebackup' => ['label'],
    ];

    /**
     * The shared data.
     *
     * @return array
     */
    public static function data(): array {
        static $data = null;
        $data ??= json_decode(file_get_contents(__DIR__ . '/../../../data/install.json'), true, 32, JSON_THROW_ON_ERROR);
        return $data;
    }

    /**
     * Whether a name is one of the computers.
     *
     * @param mixed $name
     * @return bool
     */
    public static function is_computer($name): bool {
        return is_string($name) && isset(self::data()['computers'][$name]);
    }

    /**
     * The kinds of assertion.
     *
     * @return string[]
     */
    public static function check_types(): array {
        return array_keys(self::CHECKS);
    }

    /**
     * A number as written, or null.
     *
     * @param mixed $text
     * @return int|null
     */
    private static function number($text): ?int {
        return is_string($text) && preg_match('/^(0|[1-9][0-9]{0,4})$/D', $text) ? (int) $text : null;
    }

    /**
     * The state of a computer before any command.
     *
     * @param mixed $name
     * @return array
     */
    public static function initial($name): array {
        return self::data()['computers'][self::is_computer($name) ? $name : 'new'];
    }

    /**
     * A system as it is right after installing.
     *
     * @param string $os
     * @param string $computer
     * @return array
     */
    private static function fresh(string $os, string $computer): array {
        $settings = [];
        foreach (self::data()['settings'] as $key => $allowed) {
            $settings[$key] = is_array($allowed) ? $allowed[0] : '';
        }
        $devices = [];
        foreach (self::data()['devices'][$computer] as $id => $state) {
            $devices[] = ['id' => $id, 'state' => $state, 'version' => $state === 'ok' ? 1 : 0];
        }
        return ['os' => $os, 'level' => 1, 'settings' => $settings, 'accounts' => [], 'groups' => [],
            'policies' => ['length' => 0, 'complexity' => 0, 'lockout' => 0, 'maxage' => 0, 'screenlock' => 0],
            'devices' => $devices, 'mounts' => []];
    }

    /**
     * Where a partition is.
     *
     * @param array $state
     * @param string|null $label
     * @return int[]|null index of the disk and of the partition
     */
    private static function find(array $state, ?string $label): ?array {
        foreach ($state['disks'] as $d => $disk) {
            foreach ($disk['parts'] as $p => $part) {
                if ($part['label'] === $label) {
                    return [$d, $p];
                }
            }
        }
        return null;
    }

    /**
     * The index of a disk.
     *
     * @param array $state
     * @param string|null $id
     * @return int|null
     */
    private static function find_disk(array $state, ?string $id): ?int {
        foreach ($state['disks'] as $d => $disk) {
            if ($disk['id'] === $id) {
                return $d;
            }
        }
        return null;
    }

    /**
     * The unused stretches of a disk, in order.
     *
     * @param array $disk
     * @return array of start and size
     */
    private static function gaps(array $disk): array {
        $reach = $disk['table'] === 'mbr' ? min($disk['size'], self::data()['mbrLimit']) : $disk['size'];
        $free = [];
        $at = 0;
        foreach ($disk['parts'] as $part) {
            if ($part['start'] > $at) {
                $free[] = ['start' => $at, 'size' => $part['start'] - $at];
            }
            $at = $part['start'] + $part['size'];
        }
        if ($reach > $at) {
            $free[] = ['start' => $at, 'size' => $reach - $at];
        }
        return $free;
    }

    /**
     * The family of a system.
     *
     * @param string $os
     * @return string
     */
    private static function family(string $os): string {
        return self::data()['systems'][$os]['family'];
    }

    /**
     * Take partitions that no longer hold a system out of the boot menu.
     *
     * @param array $state
     */
    private static function tidy_boot(array &$state): void {
        $alive = [];
        foreach ($state['disks'] as $disk) {
            foreach ($disk['parts'] as $part) {
                if ($part['system']) {
                    $alive[] = $part['label'];
                }
            }
        }
        $entries = array_values(array_filter($state['boot']['entries'], fn($label) => in_array($label, $alive, true)));
        $state['boot']['entries'] = $entries;
        if (!in_array($state['boot']['default'], $entries, true)) {
            $state['boot']['default'] = $entries[0] ?? '';
        }
        if (!$entries) {
            $state['boot']['manager'] = '';
        }
    }

    /**
     * Write the boot menu of a family: an osw loader lists only osw systems, an osl loader lists all.
     *
     * @param array $state
     * @param string $family
     * @param string $first
     */
    private static function write_boot(array &$state, string $family, string $first): void {
        $entries = [];
        foreach ($state['disks'] as $disk) {
            foreach ($disk['parts'] as $part) {
                if ($part['system'] && ($family === 'osl' || self::family($part['system']['os']) === 'osw')) {
                    $entries[] = $part['label'];
                }
            }
        }
        $default = in_array($first, $entries, true) ? $first : ($entries[0] ?? '');
        $state['boot'] = ['manager' => $entries ? $family : '', 'entries' => $entries, 'default' => $default];
    }

    /**
     * Whether the firmware can start from a disk with this partition table.
     *
     * @param array $state
     * @param array $disk
     * @return bool
     */
    private static function mode_fits(array $state, array $disk): bool {
        return $disk['table'] === ($state['firmware']['mode'] === 'uefi' ? 'gpt' : 'mbr');
    }

    /**
     * Start the system on a partition.
     *
     * @param array $state
     * @param string $label
     * @return string|null
     */
    private static function start_system(array &$state, string $label): ?string {
        $at = self::find($state, $label);
        if (!$at || !self::mode_fits($state, $state['disks'][$at[0]])) {
            return 'noboot';
        }
        $state['env'] = ['type' => 'os', 'value' => $label];
        return null;
    }

    /**
     * The fw commands.
     *
     * @param array $state
     * @param string[] $args
     * @return string|null
     */
    private static function firmware_command(array &$state, array $args): ?string {
        $what = $args[0] ?? '';
        $value = $args[1] ?? '';
        if ($what === 'update' && count($args) === 1) {
            if ($state['firmware']['version'] >= self::data()['latestFirmware']) {
                return 'latest';
            }
            if ($state['power'] !== 'ac') {
                return 'nopower';
            }
            $state['firmware']['version']++;
            $state['env'] = ['type' => 'off', 'value' => ''];
            return null;
        }
        $allowed = ['mode' => ['uefi', 'legacy'], 'secureboot' => self::SWITCHES, 'bootfirst' => ['disk', 'usb']];
        if (count($args) !== 2 || !isset($allowed[$what]) || !in_array($value, $allowed[$what], true)) {
            return 'syntax';
        }
        $state['firmware'][$what] = $value;
        if ($what === 'mode' && $value === 'legacy') {
            $state['firmware']['secureboot'] = 'off';
        }
        if ($what === 'secureboot' && $value === 'on' && $state['firmware']['mode'] !== 'uefi') {
            $state['firmware']['secureboot'] = 'off';
            return 'needuefi';
        }
        $state['env'] = ['type' => 'off', 'value' => ''];
        return null;
    }

    /**
     * The boot commands.
     *
     * @param array $state
     * @param string[] $args
     * @return string|null
     */
    private static function boot_command(array &$state, array $args): ?string {
        if (($args[0] ?? '') === 'disk' && count($args) === 1) {
            return $state['boot']['default'] !== '' ? self::start_system($state, $state['boot']['default']) : 'noboot';
        }
        $os = $args[1] ?? '';
        $systems = self::data()['systems'];
        if (($args[0] ?? '') !== 'usb' || count($args) !== 2 || !isset($systems[$os])) {
            return 'syntax';
        }
        if ($state['firmware']['bootfirst'] !== 'usb') {
            return 'bootorder';
        }
        if ($state['firmware']['secureboot'] === 'on' && !$systems[$os]['signed']) {
            return 'secureboot';
        }
        if ($state['bits'] < $systems[$os]['bits']) {
            return 'cpu';
        }
        $state['env'] = ['type' => 'setup', 'value' => $os];
        return null;
    }

    /**
     * Whether a partition may not be changed because the running system is on it.
     *
     * @param array $state
     * @param array $part
     * @return bool
     */
    private static function in_use(array $state, array $part): bool {
        return $state['env']['type'] === 'os' && $state['env']['value'] === $part['label'];
    }

    /**
     * The table command.
     *
     * @param array $state
     * @param string[] $args
     * @return string|null
     */
    private static function table_command(array &$state, array $args): ?string {
        if (count($args) !== 2 || !in_array($args[1], self::TABLES, true)) {
            return 'syntax';
        }
        $d = self::find_disk($state, $args[0]);
        if ($d === null) {
            return 'nodisk';
        }
        foreach ($state['disks'][$d]['parts'] as $part) {
            if (self::in_use($state, $part)) {
                return 'inuse';
            }
        }
        $state['disks'][$d]['table'] = $args[1];
        $state['disks'][$d]['parts'] = [];
        self::tidy_boot($state);
        return null;
    }

    /**
     * The create command.
     *
     * @param array $state
     * @param string[] $args
     * @return string|null
     */
    private static function create_command(array &$state, array $args): ?string {
        [$id, $sizetext, $fs, $label] = array_pad($args, 4, '');
        $size = self::number($sizetext);
        if (count($args) !== 4 || !$size || !in_array($fs, self::FILE_SYSTEMS, true) || !preg_match(self::LABEL, $label)) {
            return 'syntax';
        }
        $d = self::find_disk($state, $id);
        if ($d === null) {
            return 'nodisk';
        }
        $disk = $state['disks'][$d];
        if (!$disk['table']) {
            return 'notable';
        }
        if (self::find($state, $label)) {
            return 'label';
        }
        if (count($disk['parts']) >= ($disk['table'] === 'mbr' ? self::data()['mbrParts'] : self::data()['gptParts'])) {
            return 'partlimit';
        }
        foreach (self::gaps($disk) as $gap) {
            if ($gap['size'] >= $size) {
                $disk['parts'][] = ['label' => $label, 'fs' => $fs, 'start' => $gap['start'], 'size' => $size, 'used' => 0,
                    'data' => false, 'system' => null];
                usort($disk['parts'], fn($a, $b) => $a['start'] <=> $b['start']);
                $state['disks'][$d] = $disk;
                return null;
            }
        }
        return 'nospace';
    }

    /**
     * The commands on one partition.
     *
     * @param array $state
     * @param string $command
     * @param string[] $args
     * @return string|null
     */
    private static function partition_command(array &$state, string $command, array $args): ?string {
        if (count($args) !== ($command === 'delete' ? 1 : 2)) {
            return 'syntax';
        }
        $at = self::find($state, $args[0]);
        if (!$at) {
            return 'nopart';
        }
        [$d, $p] = $at;
        $part = $state['disks'][$d]['parts'][$p];
        if ($command === 'mount') {
            if (!preg_match('~^(/[a-z0-9_]{0,15}|[D-Z]:)$~D', $args[1])) {
                return 'syntax';
            }
            if (self::in_use($state, $part) || $part['fs'] === 'esp' || $part['fs'] === 'swap') {
                return 'inuse';
            }
            [$rd, $rp] = self::find($state, $state['env']['value']);
            $mounts = array_values(array_filter(
                $state['disks'][$rd]['parts'][$rp]['system']['mounts'],
                fn($m) => $m['point'] !== $args[1] && $m['label'] !== $part['label']
            ));
            $mounts[] = ['point' => $args[1], 'label' => $part['label']];
            $state['disks'][$rd]['parts'][$rp]['system']['mounts'] = $mounts;
            return null;
        }
        if ($command === 'delete' || $command === 'format') {
            if ($command === 'format' && !in_array($args[1], self::FILE_SYSTEMS, true)) {
                return 'syntax';
            }
            if (self::in_use($state, $part)) {
                return 'inuse';
            }
            if ($command === 'delete') {
                array_splice($state['disks'][$d]['parts'], $p, 1);
            } else {
                $state['disks'][$d]['parts'][$p] = array_merge($part, ['fs' => $args[1], 'used' => 0, 'data' => false,
                    'system' => null]);
            }
            self::tidy_boot($state);
            return null;
        }
        $size = self::number($args[1]);
        if (!$size) {
            return 'syntax';
        }
        if ($command === 'shrink') {
            if ($size >= $part['size']) {
                return 'syntax';
            }
            if ($size < $part['used'] + ($part['used'] ? 1 : 0)) {
                return 'toofull';
            }
        } else {
            if ($size <= $part['size']) {
                return 'syntax';
            }
            $room = 0;
            foreach (self::gaps($state['disks'][$d]) as $gap) {
                if ($gap['start'] === $part['start'] + $part['size']) {
                    $room = $gap['size'];
                }
            }
            if ($room < $size - $part['size']) {
                return 'nospace';
            }
        }
        $state['disks'][$d]['parts'][$p]['size'] = $size;
        return null;
    }

    /**
     * Why a system cannot be put on this computer, or null.
     *
     * @param array $state
     * @param string $os
     * @return string|null
     */
    private static function unmet(array $state, string $os): ?string {
        $spec = self::data()['systems'][$os];
        if ($state['bits'] < $spec['bits']) {
            return 'cpu';
        }
        if ($state['ram'] < $spec['ram']) {
            return 'ram';
        }
        if ($spec['tpm'] && !$state['tpm']) {
            return 'tpm';
        }
        return $spec['uefi'] && $state['firmware']['mode'] !== 'uefi' ? 'needuefi' : null;
    }

    /**
     * The install command.
     *
     * @param array $state
     * @param string[] $args
     * @return string|null
     */
    private static function install_command(array &$state, array $args): ?string {
        $os = $state['env']['value'];
        if (count($args) !== 1) {
            return 'syntax';
        }
        $at = self::find($state, $args[0]);
        if (!$at) {
            return 'nopart';
        }
        [$d, $p] = $at;
        $disk = $state['disks'][$d];
        $part = $disk['parts'][$p];
        $unmet = self::unmet($state, $os);
        if ($unmet) {
            return $unmet;
        }
        if (!self::mode_fits($state, $disk)) {
            return 'tablemode';
        }
        if ($state['firmware']['mode'] === 'uefi' && !in_array('esp', array_column($disk['parts'], 'fs'), true)) {
            return 'noesp';
        }
        $spec = self::data()['systems'][$os];
        if ($part['fs'] !== self::data()['systemFs'][$spec['family']]) {
            return 'filesystem';
        }
        if ($part['size'] < $spec['disk']) {
            return 'small';
        }
        if ($part['data'] || $part['system']) {
            return 'notempty';
        }
        $state['disks'][$d]['parts'][$p]['system'] = self::fresh($os, $state['computer']);
        $state['disks'][$d]['parts'][$p]['used'] = $spec['used'];
        self::write_boot($state, $spec['family'], $part['label']);
        $state['env'] = ['type' => 'os', 'value' => $part['label']];
        $state['firmware']['bootfirst'] = 'disk';
        return null;
    }

    /**
     * Why a password does not obey the policies of a system.
     *
     * @param array $system
     * @param string $password a dash is no password
     * @return string|null
     */
    private static function password_error(array $system, string $password): ?string {
        if ($password !== '-' && !preg_match(self::PASSWORD, $password)) {
            return 'syntax';
        }
        $text = $password === '-' ? '' : $password;
        if (strlen($text) < $system['policies']['length']) {
            return 'tooshort';
        }
        if ($system['policies']['complexity']) {
            $kinds = 0;
            foreach (['/[a-z]/', '/[A-Z]/', '/[0-9]/', '/[^a-zA-Z0-9]/'] as $kind) {
                $kinds += preg_match($kind, $text);
            }
            if ($kinds < 3) {
                return 'simple';
            }
        }
        return null;
    }

    /**
     * The account commands.
     *
     * @param array $system
     * @param string[] $args
     * @return string|null
     */
    private static function account_command(array &$system, array $args): ?string {
        [$action, $name, $extra, $password] = array_pad($args, 4, '');
        $sizes = ['add' => 4, 'delete' => 2, 'type' => 3, 'disable' => 2, 'enable' => 2, 'password' => 3];
        if (!isset($sizes[$action]) || count($args) !== $sizes[$action] || !preg_match(self::NAME, $name)) {
            return 'syntax';
        }
        $index = array_search($name, array_column($system['accounts'], 'name'), true);
        if ($action === 'add') {
            if (!in_array($extra, self::ACCOUNT_TYPES, true)) {
                return 'syntax';
            }
            if ($index !== false) {
                return 'exists';
            }
            if (count($system['accounts']) >= self::data()['maxAccounts']) {
                return 'toomany';
            }
            if (!$system['accounts'] && $extra !== 'admin') {
                return 'firstadmin';
            }
            $error = self::password_error($system, $password);
            if ($error) {
                return $error;
            }
            $system['accounts'][] = ['name' => $name, 'type' => $extra, 'password' => $password !== '-', 'enabled' => true,
                'groups' => []];
            return null;
        }
        if ($index === false) {
            return 'nouser';
        }
        $admins = array_keys(array_filter($system['accounts'], fn($a) => $a['type'] === 'admin' && $a['enabled']));
        $lastadmin = $admins === [$index];
        if ($action === 'password') {
            $error = self::password_error($system, $extra);
            if ($error) {
                return $error;
            }
            $system['accounts'][$index]['password'] = $extra !== '-';
        } else if ($action === 'type') {
            if (!in_array($extra, self::ACCOUNT_TYPES, true)) {
                return 'syntax';
            }
            if ($lastadmin && $extra !== 'admin') {
                return 'lastadmin';
            }
            $system['accounts'][$index]['type'] = $extra;
        } else if ($action === 'enable') {
            $system['accounts'][$index]['enabled'] = true;
        } else {
            if ($lastadmin) {
                return 'lastadmin';
            }
            if ($action === 'disable') {
                $system['accounts'][$index]['enabled'] = false;
            } else {
                array_splice($system['accounts'], $index, 1);
            }
        }
        return null;
    }

    /**
     * The group commands.
     *
     * @param array $system
     * @param string[] $args
     * @return string|null
     */
    private static function group_command(array &$system, array $args): ?string {
        [$action, $name] = array_pad($args, 2, '');
        if (count($args) !== 2 || !in_array($action, ['add', 'delete'], true) || !preg_match(self::NAME, $name)) {
            return 'syntax';
        }
        $exists = in_array($name, $system['groups'], true);
        if ($action === 'add') {
            if ($exists) {
                return 'exists';
            }
            if (count($system['groups']) >= self::data()['maxGroups']) {
                return 'toomany';
            }
            $system['groups'][] = $name;
            return null;
        }
        if (!$exists) {
            return 'nogroup';
        }
        $without = fn($list) => array_values(array_filter($list, fn($g) => $g !== $name));
        $system['groups'] = $without($system['groups']);
        foreach ($system['accounts'] as $i => $account) {
            $system['accounts'][$i]['groups'] = $without($account['groups']);
        }
        return null;
    }

    /**
     * The member commands.
     *
     * @param array $system
     * @param string[] $args
     * @return string|null
     */
    private static function member_command(array &$system, array $args): ?string {
        [$action, $name, $group] = array_pad($args, 3, '');
        if (count($args) !== 3 || !in_array($action, ['add', 'remove'], true)) {
            return 'syntax';
        }
        $index = array_search($name, array_column($system['accounts'], 'name'), true);
        if ($index === false) {
            return 'nouser';
        }
        if (!in_array($group, $system['groups'], true)) {
            return 'nogroup';
        }
        $groups = array_values(array_filter($system['accounts'][$index]['groups'], fn($g) => $g !== $group));
        if ($action === 'add') {
            $groups[] = $group;
        }
        $system['accounts'][$index]['groups'] = $groups;
        return null;
    }

    /**
     * Whether a value is one a setting takes.
     *
     * @param string $key
     * @param string $value
     * @return bool
     */
    private static function valid_setting(string $key, string $value): bool {
        $allowed = self::data()['settings'][$key] ?? null;
        if ($allowed === null) {
            return false;
        }
        if ($allowed === 'name') {
            return (bool) preg_match('/^[A-Za-z0-9-]{1,15}$/D', $value);
        }
        if ($allowed === 'address') {
            $octet = '(25[0-5]|2[0-4][0-9]|1[0-9][0-9]|[1-9]?[0-9])';
            return (bool) preg_match("/^{$octet}(\\.{$octet}){3}$/D", $value);
        }
        return in_array($value, $allowed, true);
    }

    /**
     * The set command.
     *
     * @param array $system
     * @param string[] $args
     * @return string|null
     */
    private static function set_command(array &$system, array $args): ?string {
        [$key, $value] = array_pad($args, 2, '');
        if (count($args) !== 2 || !self::valid_setting($key, $value)) {
            return 'syntax';
        }
        if (in_array($key, ['ip', 'mask', 'gateway', 'dns'], true) && $system['settings']['dhcp'] === 'on') {
            return 'dhcp';
        }
        $system['settings'][$key] = $value;
        return null;
    }

    /**
     * The policy command.
     *
     * @param array $system
     * @param string[] $args
     * @return string|null
     */
    private static function policy_command(array &$system, array $args): ?string {
        [$key, $text] = array_pad($args, 2, '');
        $value = null;
        if (count($args) === 2) {
            if ($key === 'complexity') {
                $value = in_array($text, self::SWITCHES, true) ? (int) ($text === 'on') : null;
            } else {
                $number = self::number($text);
                $max = self::data()['policies'][$key] ?? null;
                $value = $number !== null && $max !== null && $number <= $max ? $number : null;
            }
        }
        if ($value === null) {
            return 'syntax';
        }
        $system['policies'][$key] = $value;
        return null;
    }

    /**
     * The driver command.
     *
     * @param array $system
     * @param string[] $args
     * @return string|null
     */
    private static function driver_command(array &$system, array $args): ?string {
        [$action, $id] = array_pad($args, 2, '');
        if (count($args) !== 2 || !in_array($action, self::DRIVER_ACTIONS, true)) {
            return 'syntax';
        }
        $index = array_search($id, array_column($system['devices'], 'id'), true);
        if ($index === false) {
            return 'nodevice';
        }
        $device = $system['devices'][$index];
        if ($action === 'install') {
            if ($device['version'] > 0 && $device['state'] !== 'basic') {
                return 'exists';
            }
            $device['state'] = 'ok';
            $device['version'] = 1;
        } else if ($action === 'update') {
            if ($device['state'] !== 'ok') {
                return 'nodriver';
            }
            if ($device['version'] >= self::data()['latestLevel']) {
                return 'latest';
            }
            $device['version']++;
        } else if ($action === 'rollback') {
            if ($device['state'] !== 'ok' || $device['version'] < 2) {
                return 'nodriver';
            }
            $device['version']--;
        } else if ($action === 'disable') {
            if ($device['state'] === 'disabled') {
                return 'exists';
            }
            $device['state'] = 'disabled';
        } else {
            if ($device['state'] !== 'disabled') {
                return 'exists';
            }
            $device['state'] = $device['version'] > 0 ? 'ok' : 'missing';
        }
        $system['devices'][$index] = $device;
        return null;
    }

    /**
     * The update command.
     *
     * @param array $system
     * @param string[] $args
     * @return string|null
     */
    private static function update_command(array &$system, array $args): ?string {
        if ($args) {
            return 'syntax';
        }
        if ($system['level'] >= self::data()['latestLevel']) {
            return 'latest';
        }
        $system['level']++;
        return null;
    }

    /**
     * The upgrade command.
     *
     * @param array $state
     * @param string[] $args
     * @return string|null
     */
    private static function upgrade_command(array &$state, array $args): ?string {
        $systems = self::data()['systems'];
        $os = $args[0] ?? '';
        if (count($args) !== 1 || !isset($systems[$os])) {
            return 'syntax';
        }
        [$d, $p] = self::find($state, $state['env']['value']);
        $part = $state['disks'][$d]['parts'][$p];
        $old = $part['system']['os'];
        if ($systems[$old]['upgrade'] !== $os) {
            return 'noupgrade';
        }
        $unmet = self::unmet($state, $os);
        if ($unmet) {
            return $unmet;
        }
        if ($part['size'] < $systems[$os]['disk']) {
            return 'small';
        }
        $part['used'] += $systems[$os]['used'] - $systems[$old]['used'];
        $part['system']['os'] = $os;
        $part['system']['level'] = 1;
        $state['disks'][$d]['parts'][$p] = $part;
        return null;
    }

    /**
     * The image commands.
     *
     * @param array $state
     * @param string[] $args
     * @return string|null
     */
    private static function image_command(array &$state, array $args): ?string {
        [$action, $name] = array_pad($args, 2, '');
        $image = null;
        foreach ($state['images'] as $candidate) {
            if ($candidate['name'] === $name) {
                $image = $candidate;
                break;
            }
        }
        if ($action === 'restore' && count($args) === 2) {
            if ($state['env']['type'] !== 'setup') {
                return 'needsetup';
            }
            if (!$image) {
                return 'noimage';
            }
            $d = self::find_disk($state, $image['disk']);
            // A partition made since the image was taken may carry the same name on another disk.
            foreach ($image['parts'] as $part) {
                $at = self::find($state, $part['label']);
                if ($at && $at[0] !== $d) {
                    return 'label';
                }
            }
            $state['disks'][$d]['table'] = $image['table'];
            $state['disks'][$d]['parts'] = $image['parts'];
            $state['boot'] = $image['boot'];
            self::tidy_boot($state);
            return null;
        }
        if ($action !== 'create' || count($args) !== 4 || !preg_match(self::LABEL, $name)) {
            return 'syntax';
        }
        if ($state['env']['type'] === 'off') {
            return 'notrunning';
        }
        $source = self::find_disk($state, $args[2]);
        $target = self::find($state, $args[3]);
        if ($source === null) {
            return 'nodisk';
        }
        if (!$target) {
            return 'nopart';
        }
        [$d, $p] = $target;
        if ($d === $source) {
            return 'samedisk';
        }
        if ($image) {
            return 'exists';
        }
        if (count($state['images']) >= self::data()['maxImages']) {
            return 'toomany';
        }
        $size = array_sum(array_column($state['disks'][$source]['parts'], 'used'));
        $part = $state['disks'][$d]['parts'][$p];
        if ($part['used'] + $size > $part['size']) {
            return 'nospace';
        }
        $state['disks'][$d]['parts'][$p]['used'] += $size;
        $state['disks'][$d]['parts'][$p]['data'] = true;
        $disk = $state['disks'][$source];
        $state['images'][] = ['name' => $name, 'disk' => $disk['id'], 'on' => $part['label'], 'table' => $disk['table'],
            'parts' => $disk['parts'], 'boot' => $state['boot']];
        return null;
    }

    /**
     * The backup command.
     *
     * @param array $state
     * @param string[] $args
     * @return string|null
     */
    private static function backup_command(array &$state, array $args): ?string {
        if (count($args) !== 2) {
            return 'syntax';
        }
        $from = self::find($state, $args[0]);
        $to = self::find($state, $args[1]);
        if (!$from || !$to) {
            return 'nopart';
        }
        if ($from === $to) {
            return 'samedisk';
        }
        $source = $state['disks'][$from[0]]['parts'][$from[1]];
        $target = $state['disks'][$to[0]]['parts'][$to[1]];
        if ($target['fs'] === 'esp' || $target['fs'] === 'swap' || $target['used'] + $source['used'] > $target['size']) {
            return 'nospace';
        }
        $state['disks'][$to[0]]['parts'][$to[1]]['used'] += $source['used'];
        $state['disks'][$to[0]]['parts'][$to[1]]['data'] = true;
        $state['backups'][] = ['from' => $source['label'], 'to' => $target['label'], 'otherDisk' => $from[0] !== $to[0]];
        return null;
    }

    /**
     * The words of a command line.
     *
     * @param mixed $line
     * @return string[]
     */
    private static function words($line): array {
        if (!is_string($line) || \core_text::strlen($line) > self::MAX_LINE) {
            return [];
        }
        return preg_split('/[ \t\r\n]+/', $line, -1, PREG_SPLIT_NO_EMPTY);
    }

    /**
     * Carry out one command. A refused command leaves the state as it was.
     *
     * @param array $state changed in place
     * @param string $line
     * @return string|null why it was refused, null when it was done
     */
    public static function apply(array &$state, string $line): ?string {
        $args = self::words($line);
        $command = array_shift($args);
        if ($command === null) {
            return 'syntax';
        }
        if ($command === 'power') {
            if (count($args) !== 1 || !in_array($args[0], ['ac', 'battery'], true)) {
                return 'syntax';
            }
            if ($args[0] === 'battery' && $state['computer'] !== 'laptop') {
                return 'nobattery';
            }
            $state['power'] = $args[0];
            return null;
        }
        if ($command === 'fw') {
            return self::firmware_command($state, $args);
        }
        if ($command === 'boot') {
            return self::boot_command($state, $args);
        }
        if ($command === 'start') {
            if (count($args) !== 1) {
                return 'syntax';
            }
            return in_array($args[0], $state['boot']['entries'], true) ? self::start_system($state, $args[0]) : 'noboot';
        }
        if ($command === 'image') {
            return self::image_command($state, $args);
        }
        if (in_array($command, ['table', 'create', 'delete', 'format', 'shrink', 'extend'], true)) {
            if ($state['env']['type'] === 'off') {
                return 'notrunning';
            }
            if ($command === 'table') {
                return self::table_command($state, $args);
            }
            return $command === 'create' ? self::create_command($state, $args)
                : self::partition_command($state, $command, $args);
        }
        if ($command === 'install' || $command === 'repair') {
            if ($state['env']['type'] !== 'setup') {
                return 'needsetup';
            }
            if ($command === 'install') {
                return self::install_command($state, $args);
            }
            if ($args) {
                return 'syntax';
            }
            self::write_boot($state, self::family($state['env']['value']), $state['boot']['default']);
            return $state['boot']['entries'] ? null : 'noboot';
        }
        $system = ['set', 'account', 'group', 'member', 'policy', 'driver', 'update'];
        if (!in_array($command, array_merge($system, ['mount', 'upgrade', 'backup', 'bootdefault']), true)) {
            return 'syntax';
        }
        $at = $state['env']['type'] === 'os' ? self::find($state, $state['env']['value']) : null;
        if (!$at || !$state['disks'][$at[0]]['parts'][$at[1]]['system']) {
            return 'needos';
        }
        if ($command === 'mount') {
            return self::partition_command($state, $command, $args);
        }
        if ($command === 'upgrade') {
            return self::upgrade_command($state, $args);
        }
        if ($command === 'backup') {
            return self::backup_command($state, $args);
        }
        if ($command === 'bootdefault') {
            if (count($args) !== 1) {
                return 'syntax';
            }
            if (!in_array($args[0], $state['boot']['entries'], true)) {
                return 'noboot';
            }
            $state['boot']['default'] = $args[0];
            return null;
        }
        $method = $command . '_command';
        return self::$method($state['disks'][$at[0]]['parts'][$at[1]]['system'], $args);
    }

    /**
     * Carry out the commands in order; refused ones are skipped.
     *
     * @param array $state
     * @param string[] $lines
     * @return array the state
     */
    public static function run(array $state, array $lines): array {
        foreach (array_slice($lines, 0, self::MAX_COMMANDS) as $line) {
            self::apply($state, $line);
        }
        return $state;
    }

    /**
     * The computer of a scene as the student gets it: after the setup commands, switched off.
     *
     * @param array|null $scene computer and setup
     * @return array
     */
    public static function prepare(?array $scene): array {
        $setup = is_array($scene['setup'] ?? null) ? array_slice($scene['setup'], 0, self::MAX_SETUP) : [];
        $state = self::run(self::initial($scene['computer'] ?? null), $setup);
        $state['env'] = ['type' => 'off', 'value' => ''];
        return $state;
    }

    /**
     * The commands of an answer held as text, one per line or separated by semicolons.
     *
     * @param string $text
     * @return string[]
     */
    public static function parse(string $text): array {
        $lines = [];
        foreach (preg_split('/[;\r\n]+/', $text) as $line) {
            if (trim($line) !== '') {
                $lines[] = trim($line);
            }
        }
        return array_slice($lines, 0, self::MAX_COMMANDS);
    }

    /**
     * Commands as the text of an answer.
     *
     * @param string[] $lines
     * @return string
     */
    public static function serialize(array $lines): string {
        return implode(';', $lines);
    }

    /**
     * The parts of an assertion, null when it is not one.
     *
     * @param string $line
     * @return array|null type and args
     */
    public static function parse_check(string $line): ?array {
        $args = self::words($line);
        $type = array_shift($args);
        if ($type === null || !isset(self::CHECKS[$type]) || count($args) !== count(self::CHECKS[$type])) {
            return null;
        }
        foreach (self::CHECKS[$type] as $i => $kind) {
            $value = $args[$i];
            if (is_array($kind)) {
                $fits = in_array($value, $kind, true);
            } else if ($kind === 'num') {
                $fits = self::number($value) !== null;
            } else if ($kind === 'os') {
                $fits = isset(self::data()['systems'][$value]);
            } else if ($kind === 'disk') {
                $fits = (bool) preg_match('/^d[1-9]$/D', $value);
            } else {
                $fits = \core_text::strlen($value) <= 32;
            }
            if (!$fits) {
                return null;
            }
        }
        return ['type' => $type, 'args' => $args];
    }

    /**
     * Whether a state meets an assertion.
     *
     * @param array $s
     * @param string $type
     * @param string[] $a
     * @return bool
     */
    private static function meets(array $s, string $type, array $a): bool {
        $parts = [];
        $systems = [];
        $labels = [];
        foreach ($s['disks'] as $disk) {
            foreach ($disk['parts'] as $part) {
                $parts[] = $part;
                $labels[$part['label']] = $part;
                if ($part['system']) {
                    $systems[] = ['disk' => $disk['id'], 'part' => $part, 'system' => $part['system']];
                }
            }
        }
        $d = self::find_disk($s, $a[0] ?? null);
        $disk = $d === null ? null : $s['disks'][$d];
        $part = $labels[$a[0] ?? ''] ?? null;
        // Whether any installed copy of the system named first passes a test.
        $some = function (callable $test) use ($systems, $a): bool {
            foreach ($systems as $entry) {
                if ($entry['system']['os'] === $a[0] && $test($entry)) {
                    return true;
                }
            }
            return false;
        };
        $named = function (array $list, string $key, string $name): ?array {
            foreach ($list as $item) {
                if ($item[$key] === $name) {
                    return $item;
                }
            }
            return null;
        };
        $account = fn($e) => $named($e['system']['accounts'], 'name', $a[1]);
        $device = fn($e) => $named($e['system']['devices'], 'id', $a[1]);
        $policy = fn($e) => $e['system']['policies'][$type] >= 1 && $e['system']['policies'][$type] <= (int) $a[1];
        if (isset(self::data()['settings'][$type])) {
            return $some(fn($e) => $e['system']['settings'][$type] === $a[1]);
        }
        switch ($type) {
            case 'table':
                return $disk !== null && $disk['table'] === $a[1];
            case 'partcount':
                return $disk !== null && count($disk['parts']) === (int) $a[1];
            case 'haspart':
                return $disk !== null && (bool) array_filter(
                    $disk['parts'],
                    fn($p) => $p['fs'] === $a[1] && $p['size'] >= (int) $a[2]
                );
            case 'esp':
                return $disk !== null && in_array('esp', array_column($disk['parts'], 'fs'), true);
            case 'swap':
                return (bool) array_filter($parts, fn($p) => $p['fs'] === 'swap' && $p['size'] >= (int) $a[0]);
            case 'free':
                return $disk !== null && array_sum(array_column(self::gaps($disk), 'size')) >= (int) $a[1];
            case 'fs':
                return $part !== null && $part['fs'] === $a[1];
            case 'size':
                return $part !== null && $part['size'] >= (int) $a[1] && $part['size'] <= (int) $a[2];
            case 'mounted':
                return $some(fn($e) => (bool) array_filter(
                    $e['system']['mounts'],
                    fn($m) => $m['label'] === $a[1] && $m['point'] === $a[2]
                ));
            case 'kept':
                return $part !== null && $part['data'];
            case 'gone':
                return $part === null;
            case 'installed':
                return $some(fn() => true);
            case 'notinstalled':
                return !$some(fn() => true);
            case 'oscount':
                return count($systems) === (int) $a[0];
            case 'ossize':
                return $some(fn($e) => $e['part']['size'] >= (int) $a[1]);
            case 'osdisk':
                return $some(fn($e) => $e['disk'] === $a[1]);
            case 'ospart':
                return $some(fn($e) => $e['part']['label'] === $a[1]);
            case 'level':
                return $some(fn($e) => $e['system']['level'] >= (int) $a[1]);
            case 'bootentry':
                return $some(fn($e) => in_array($e['part']['label'], $s['boot']['entries'], true));
            case 'bootdefault':
                return $some(fn($e) => $s['boot']['default'] === $e['part']['label']);
            case 'manager':
                return $s['boot']['manager'] === $a[0];
            case 'fwmode':
                return $s['firmware']['mode'] === $a[0];
            case 'secureboot':
                return $s['firmware']['secureboot'] === $a[0];
            case 'bootfirst':
                return $s['firmware']['bootfirst'] === $a[0];
            case 'fwversion':
                return $s['firmware']['version'] >= (int) $a[0];
            case 'user':
                return $some(fn($e) => $account($e) !== null);
            case 'nouser':
                return $some(fn($e) => $account($e) === null);
            case 'usertype':
                return $some(fn($e) => ($account($e)['type'] ?? null) === $a[2]);
            case 'userdisabled':
                return $some(fn($e) => ($account($e)['enabled'] ?? null) === false);
            case 'userenabled':
                return $some(fn($e) => ($account($e)['enabled'] ?? null) === true);
            case 'haspassword':
                return $some(fn($e) => !empty($account($e)['password']));
            case 'group':
                return $some(fn($e) => in_array($a[1], $e['system']['groups'], true));
            case 'nogroup':
                return $some(fn($e) => !in_array($a[1], $e['system']['groups'], true));
            case 'member':
                return $some(fn($e) => in_array($a[2], $account($e)['groups'] ?? [], true));
            case 'notmember':
                return $some(fn($e) => $account($e) !== null && !in_array($a[2], $account($e)['groups'], true));
            case 'minlength':
                return $some(fn($e) => $e['system']['policies']['length'] >= (int) $a[1]);
            case 'complexity':
                return $some(fn($e) => $e['system']['policies']['complexity'] === (int) ($a[1] === 'on'));
            case 'lockout':
            case 'maxage':
            case 'screenlock':
                return $some($policy);
            case 'device':
                return $some(fn($e) => ($device($e)['state'] ?? null) === 'ok');
            case 'deviceoff':
                return $some(fn($e) => ($device($e)['state'] ?? null) === 'disabled');
            case 'driver':
                return $some(fn($e) => ($device($e)['state'] ?? null) === 'ok' && $device($e)['version'] === (int) $a[2]);
            case 'image':
                return in_array($a[0], array_column($s['images'], 'name'), true);
            case 'backup':
                return (bool) array_filter($s['backups'], fn($b) => $b['from'] === $a[0] && $b['to'] === $a[1]);
            case 'safebackup':
                return (bool) array_filter($s['backups'], fn($b) => $b['from'] === $a[0] && $b['otherDisk']);
        }
        return false;
    }

    /**
     * Judge a state against assertions; one that cannot be read is never met.
     *
     * @param array $state
     * @param string[] $checks
     * @return array results, right and total
     */
    public static function evaluate(array $state, array $checks): array {
        $results = [];
        foreach (array_slice($checks, 0, self::MAX_CHECKS) as $line) {
            $check = self::parse_check((string) $line);
            $results[] = $check !== null && self::meets($state, $check['type'], $check['args']);
        }
        return ['results' => $results, 'right' => count(array_filter($results)), 'total' => max(1, count($results))];
    }

    /**
     * Judge the answer to an exercise.
     *
     * @param array $config an install scenario
     * @param string[] $commands
     * @return array results, right and total
     */
    public static function check(array $config, array $commands): array {
        $state = self::run(self::prepare($config['scene'] ?? null), $commands);
        return self::evaluate($state, $config['spec']['checks'] ?? []);
    }
}
