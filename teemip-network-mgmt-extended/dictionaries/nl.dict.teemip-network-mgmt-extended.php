<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//////////////////////////////////////////////////////////////////////
// Classes in 'teemip-network-mgmt-extended Module'
//////////////////////////////////////////////////////////////////////
//

//
// Class: InterfaceConnector
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:InterfaceConnector' => 'Interfaceconnector',
	'Class:InterfaceConnector+' => 'Connector die op netwerkinterfaces gebruikt wordt',
	'Class:InterfaceConnector/Attribute:description' => 'Omschrijving',
	'Class:InterfaceConnector/Attribute:description+' => '',
	'Class:InterfaceConnector/Attribute:physicalinterfaces_list' => 'Fysieke interfaces',
	'Class:InterfaceConnector/Attribute:physicalinterfaces_list+' => 'Fysieke interfaces met deze connector',
));

//
// Class: Layer2Protocol
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:Layer2Protocol' => 'Laag 2-protocol',
	'Class:Layer2Protocol+' => 'Laag 2-protocol dat op netwerkinterfaces gebruikt wordt',
	'Class:Layer2Protocol/Attribute:description' => 'Omschrijving',
	'Class:Layer2Protocol/Attribute:description+' => '',
	'Class:Layer2Protocol/Attribute:ipinterfaces_list' => 'Netwerkinterfaces',
	'Class:Layer2Protocol/Attribute:ipinterfaces_list+' => 'Netwerkinterfaces die dit protocol gebruiken',
));

//
// Class: InterfaceSpeed
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:InterfaceSpeed' => 'Interfacesnelheid',
	'Class:InterfaceSpeed+' => 'Snelheid die op netwerkinterfaces ingesteld is',
	'Class:InterfaceSpeed/Attribute:raw' => 'Werkelijke waarde',
	'Class:InterfaceSpeed/Attribute:raw+' => 'Waarde ter ondersteuning van sortering en programmering',
	'Class:InterfaceSpeed/Attribute:description' => 'Omschrijving',
	'Class:InterfaceSpeed/Attribute:description+' => '',
	'Class:InterfaceSpeed/Attribute:ipinterfaces_list' => 'Netwerkinterfaces',
	'Class:InterfaceSpeed/Attribute:ipinterfaces_list+' => 'Netwerkinterfaces met deze snelheid',
));

//
// Class: IPInterface
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPInterface/Attribute:interfacespeed_id' => 'Snelheid',
	'Class:IPInterface/Attribute:interfacespeed_id+' => 'Maximale snelheid die op de interface beschikbaar is',
	'Class:IPInterface/Attribute:layer2protocol_id' => 'Protocol',
	'Class:IPInterface/Attribute:layer2protocol_id+' => 'Laag 2-protocol',
	'Class:IPInterface/Attribute:mtu' => 'MTU',
	'Class:IPInterface/Attribute:mtu+' => 'Maximum Transmission Unit',
));

//
// Class: ClusterNetwork
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:ClusterNetwork' => 'Netwerkcluster',
	'Class:ClusterNetwork+' => 'Cluster van netwerkapparaten',
	'Class:ClusterNetwork:baseinfo' => 'Algemene informatie',
	'Class:ClusterNetwork:moreinfo' => 'Meer informatie',
	'Class:ClusterNetwork:Date' => 'Datums',
	'Class:ClusterNetwork:otherinfo' => 'Overige informatie',
	'Class:ClusterNetwork/Attribute:type' => 'Type',
	'Class:ClusterNetwork/Attribute:type+' => '',
	'Class:ClusterNetwork/Attribute:type/Value:loadbalancing' => 'Load balancing',
	'Class:ClusterNetwork/Attribute:type/Value:loadbalancing+' => '',
	'Class:ClusterNetwork/Attribute:type/Value:highavailability' => 'Hoge beschikbaarheid',
	'Class:ClusterNetwork/Attribute:type/Value:highavailability+' => '',
	'Class:ClusterNetwork/Attribute:type/Value:highperformance' => 'Hoge prestaties',
	'Class:ClusterNetwork/Attribute:type/Value:highperformance+' => '',
	'Class:ClusterNetwork/Attribute:mode' => 'Modus',
	'Class:ClusterNetwork/Attribute:mode+' => '',
	'Class:ClusterNetwork/Attribute:mode/Value:active_standby' => 'Actief / Stand-by',
	'Class:ClusterNetwork/Attribute:mode/Value:active_standby+' => '',
	'Class:ClusterNetwork/Attribute:mode/Value:active_passive' => 'Actief / Passief',
	'Class:ClusterNetwork/Attribute:mode/Value:active_passive+' => '',
	'Class:ClusterNetwork/Attribute:mode/Value:active_active' => 'Actief / Actief',
	'Class:ClusterNetwork/Attribute:mode/Value:active_active+' => '',
	'Class:ClusterNetwork/Attribute:status' => 'Status',
	'Class:ClusterNetwork/Attribute:status+' => '',
	'Class:ClusterNetwork/Attribute:status/Value:production' => 'Productie',
	'Class:ClusterNetwork/Attribute:status/Value:production+' => '',
	'Class:ClusterNetwork/Attribute:status/Value:implementation' => 'Implementatie',
	'Class:ClusterNetwork/Attribute:status/Value:implementation+' => '',
    'Class:ClusterNetwork/Attribute:status/Value:obsolete' => 'Verouderd',
    'Class:ClusterNetwork/Attribute:status/Value:obsolete+' => '',
	'Class:ClusterNetwork/Attribute:networkdevices_list' => 'Nodes',
	'Class:ClusterNetwork/Attribute:networkdevices_list+' => 'Lijst van alle netwerkapparaten binnen de cluster',
	'Class:ClusterNetwork/Attribute:ips_list' => 'IP-adressen',
	'Class:ClusterNetwork/Attribute:ips_list+' => 'Lijst van alle IP-adressen die door de cluster gebruikt worden',
	'Class:ClusterNetwork/Attribute:redundancy' => 'Hoge beschikbaarheid',
	'Class:ClusterNetwork/Attribute:redundancy/disabled' => 'De cluster is beschikbaar als alle netwerkapparaten beschikbaar zijn',
	'Class:ClusterNetwork/Attribute:redundancy/count' => 'De cluster is beschikbaar als minstens %1$s netwerkapparaat/netwerkapparaten beschikbaar is/zijn',
	'Class:ClusterNetwork/Attribute:redundancy/percent' => 'De cluster is beschikbaar als minstens %1$s %% van de netwerkapparaten beschikbaar is',
	'Class:ClusterNetwork/Attribute:replacement_date' => 'Vervangingsdatum',
	'Class:ClusterNetwork/Attribute:replacement_date+' => 'Streefdatum voor de vervanging van het apparaat',
	'Class:ClusterNetwork/Tab:connectablecis_list' => 'Apparaten',
	'Class:ClusterNetwork/Tab:connectablecis_list+' => 'Lijst van alle apparaten die op deze netwerkcluster aangesloten zijn',
));

//
// Class: lnkClusterNetworkToIPAddress
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkClusterNetworkToIPAddress' => 'Koppeling Netwerkcluster / IP-adres',
	'Class:lnkClusterNetworkToIPAddress+' => '',
	'Class:lnkClusterNetworkToIPAddress/Name' => '%1$s / %2$s',
	'Class:lnkClusterNetworkToIPAddress/Attribute:clusternetwork_id' => 'Netwerkcluster',
	'Class:lnkClusterNetworkToIPAddress/Attribute:clusternetwork_id+' => '',
	'Class:lnkClusterNetworkToIPAddress/Attribute:clusternetwork_name' => 'Naam netwerkcluster',
	'Class:lnkClusterNetworkToIPAddress/Attribute:clusternetwork_name+' => '',
	'Class:lnkClusterNetworkToIPAddress/Attribute:ipaddress_id' => 'IP-adres',
	'Class:lnkClusterNetworkToIPAddress/Attribute:ipaddress_id+' => '',
	'Class:lnkClusterNetworkToIPAddress/Attribute:usage_id' => 'Gebruik',
	'Class:lnkClusterNetworkToIPAddress/Attribute:usage_id+' => '',
));

//
// Class: NetworkDeviceComponent
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:NetworkDeviceComponent' => 'Component netwerkapparaat',
	'Class:NetworkDeviceComponent+' => 'Hardwarecomponent voor netwerkapparaat',
	'Class:NetworkDeviceComponent:baseinfo' => 'Algemene informatie',
	'Class:NetworkDeviceComponent:moreinfo' => 'Meer informatie',
	'Class:NetworkDeviceComponent:Date' => 'Datums',
	'Class:NetworkDeviceComponent:otherinfo' => 'Overige informatie',
	'Class:NetworkDeviceComponent/Attribute:networkdevice_id' => 'Netwerkapparaat',
	'Class:NetworkDeviceComponent/Attribute:networkdevice_id+' => 'Netwerkapparaat waarin de component zich bevindt',
	'Class:NetworkDeviceComponent/Attribute:networkdevice_name' => 'Naam netwerkapparaat',
	'Class:NetworkDeviceComponent/Attribute:networkdevice_name+' => '',
));

//
// Class: NetworkDevice
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:NetworkDevice/Attribute:clusternetwork_id' => 'Netwerkcluster',
	'Class:NetworkDevice/Attribute:clusternetwork_id+' => 'Cluster waartoe het netwerkapparaat behoort',
	'Class:NetworkDevice/Attribute:clusternetwork_role' => 'Rol in cluster',
	'Class:NetworkDevice/Attribute:clusternetwork_role+' => 'Rol van het apparaat in de cluster',
	'Class:NetworkDevice/Attribute:clusternetwork_role/Value:active' => 'Actief',
	'Class:NetworkDevice/Attribute:clusternetwork_role/Value:active+' => '',
	'Class:NetworkDevice/Attribute:clusternetwork_role/Value:standby' => 'Stand-by',
	'Class:NetworkDevice/Attribute:clusternetwork_role/Value:standby+' => '',
	'Class:NetworkDevice/Attribute:networkdevicecomponents_list' => 'Componenten',
	'Class:NetworkDevice/Attribute:networkdevicecomponents_list+' => 'Lijst van alle componenten die aan dit netwerkapparaat gekoppeld zijn',
	'Class:NetworkDevice/Attribute:aggregatelinks_list' => 'Aggregatielinks',
	'Class:NetworkDevice/Attribute:aggregatelinks_list+' => 'Lijst van alle aggregatielinks die aan dit apparaat gekoppeld zijn',
	'Class:NetworkDevice/Attribute:snmpcredentials_id' => 'SNMP-inloggegevens',
	'Class:NetworkDevice/Attribute:snmpcredentials_id+' => 'Inloggegevens die gebruikt moeten worden om het apparaat via SNMP te bereiken',
	'Class:NetworkDevice/Attribute:replacement_date' => 'Vervangingsdatum',
	'Class:NetworkDevice/Attribute:replacement_date+' => 'Streefdatum voor de vervanging van het apparaat',
));

//
// Class: Brand
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:Brand/Attribute:logo' => 'Logo',
	'Class:Brand/Attribute:logo+' => 'Logo van het merk om de herkenning te vergemakkelijken',
));

//
// Class: Model
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:Model/Attribute:type/Value:NetworkDeviceComponent' => 'Component netwerkapparaat',
	'Class:Model/Attribute:type/Value:NetworkDeviceComponent+' => '',
    'Class:Model/Attribute:type/Value:NetworkModule' => 'Netwerkmodule',
    'Class:Model/Attribute:type/Value:NetworkModule+' => '',
	'Class:Model/Attribute:picture' => 'Afbeelding',
	'Class:Model/Attribute:picture+' => 'Afbeelding van het model om de herkenning te vergemakkelijken',
));

//
// Class: AggregateLink
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:AggregateLink' => 'Aggregatielink',
	'Class:AggregateLink+' => 'Bundelt meerdere netwerkverbindingen parallel',
	'Class:AggregateLink:peerinfo' => 'Peerinformatie',
	'Class:AggregateLink/Name' => '%2$s %1$s',
	'Class:AggregateLink/Attribute:macaddress' => 'MAC-adres',
	'Class:AggregateLink/Attribute:macaddress+' => '',
	'Class:AggregateLink/Attribute:layer2protocol_id' => 'Protocol',
	'Class:AggregateLink/Attribute:layer2protocol_id+' => 'Laag 2-protocol',
	'Class:AggregateLink/Attribute:status' => 'Status',
	'Class:AggregateLink/Attribute:status+' => '',
	'Class:AggregateLink/Attribute:status/Value:active' => 'Actief',
	'Class:AggregateLink/Attribute:status/Value:active+' => '',
	'Class:AggregateLink/Attribute:status/Value:inactive' => 'Inactief',
	'Class:AggregateLink/Attribute:status/Value:inactive+' => '',
	'Class:AggregateLink/Attribute:functionalci_id' => 'Apparaat',
	'Class:AggregateLink/Attribute:functionalci_id+' => 'Apparaat waarop de aggregatielink zich bevindt. Dit kan een aansluitbaar CI of een virtuele machine zijn',
	'Class:AggregateLink/Attribute:functionalci_name' => 'Naam apparaat',
	'Class:AggregateLink/Attribute:functionalci_name+' => '',
	'Class:AggregateLink/Attribute:description' => 'Omschrijving',
	'Class:AggregateLink/Attribute:description+' => '',
	'Class:AggregateLink/Attribute:peer_id' => 'Peer-aggregatielink',
	'Class:AggregateLink/Attribute:peer_id+' => 'Aggregatielink van het apparaat aan het andere uiteinde van deze link',
    'Class:AggregateLink/Attribute:vlans_list' => 'VLAN\'s',
    'Class:AggregateLink/Attribute:vlans_list+' => '',
    'Class:AggregateLink/Attribute:vrfs_list' => 'VRF\'s',
    'Class:AggregateLink/Attribute:vrfs_list+' => '',
	'Class:AggregateLink/Tab:ipinterfaces' => 'IP-interfaces',
	'Class:AggregateLink/Tab:ipinterfaces+' => 'Fysieke, logische of virtuele interfaces van netwerkapparaten die de aggregatie vormen'
));

//
//class: lnkAggregateLinkToVLAN
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:lnkAggregateLinkToVLAN' => 'Koppeling Aggregatielink / VLAN',
    'Class:lnkAggregateLinkToVLAN+' => '',
    'Class:lnkAggregateLinkToVLAN/Name' => '%1$s / %2$s',
    'Class:lnkAggregateLinkToVLAN/Attribute:aggregatelink_id' => 'Aggregatielink',
    'Class:lnkAggregateLinkToVLAN/Attribute:aggregatelink_id+' => '',
    'Class:lnkAggregateLinkToVLAN/Attribute:aggregatelink_name' => 'Naam aggregatielink',
    'Class:lnkAggregateLinkToVLAN/Attribute:aggregatelink_name+' => '',
    'Class:lnkAggregateLinkToVLAN/Attribute:aggregatelink_device_id' => 'Functioneel CI van aggregatielink',
    'Class:lnkAggregateLinkToVLAN/Attribute:aggregatelink_device_id+' => '',
    'Class:lnkAggregateLinkToVLAN/Attribute:aggregatelink_device_name' => 'Naam functioneel CI van aggregatielink',
    'Class:lnkAggregateLinkToVLAN/Attribute:aggregatelink_device_name+' => '',
    'Class:lnkAggregateLinkToVLAN/Attribute:vlan_id' => 'VLAN',
    'Class:lnkAggregateLinkToVLAN/Attribute:vlan_id+' => '',
    'Class:lnkAggregateLinkToVLAN/Attribute:vlan_tag' => 'VLAN-tag',
    'Class:lnkAggregateLinkToVLAN/Attribute:vlan_tag+' => '',
    'Class:lnkAggregateLinkToVLAN/Attribute:mode' => 'Modus',
    'Class:lnkAggregateLinkToVLAN/Attribute:mode+' => 'Modus tagged of untagged',
    'Class:lnkAggregateLinkToVLAN/Attribute:mode/Value:tagged' => 'Tagged',
    'Class:lnkAggregateLinkToVLAN/Attribute:mode/Value:tagged+' => '',
    'Class:lnkAggregateLinkToVLAN/Attribute:mode/Value:untagged' => 'Untagged',
    'Class:lnkAggregateLinkToVLAN/Attribute:mode/Value:untagged+' => '',
));

//
//class: lnkAggregateLinkToVRF
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:lnkAggregateLinkToVRF' => 'Koppeling Aggregatielink / VRF',
    'Class:lnkAggregateLinkToVRF+' => '',
    'Class:lnkAggregateLinkToVRF/Name' => '%1$s / %2$s',
    'Class:lnkAggregateLinkToVRF/Attribute:aggregatelink_id' => 'Aggregatielink',
    'Class:lnkAggregateLinkToVRF/Attribute:aggregatelink_id+' => '',
    'Class:lnkAggregateLinkToVRF/Attribute:aggregatelink_name' => 'Naam aggregatielink',
    'Class:lnkAggregateLinkToVRF/Attribute:aggregatelink_name+' => '',
    'Class:lnkAggregateLinkToVRF/Attribute:aggregatelink_device_id' => 'Functioneel CI van aggregatielink',
    'Class:lnkAggregateLinkToVRF/Attribute:aggregatelink_device_id+' => '',
    'Class:lnkAggregateLinkToVRF/Attribute:aggregatelink_device_name' => 'Naam functioneel CI van aggregatielink',
    'Class:lnkAggregateLinkToVRF/Attribute:aggregatelink_device_name+' => '',
    'Class:lnkAggregateLinkToVRF/Attribute:vrf_id' => 'VRF',
    'Class:lnkAggregateLinkToVRF/Attribute:vrf_id+' => '',
    'Class:lnkAggregateLinkToVRF/Attribute:vrf_name' => 'Naam VRF',
    'Class:lnkAggregateLinkToVRF/Attribute:vrf_name+' => '',
));

//
// Class: PhysicalInterface
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:PhysicalInterface/Attribute:interfaceconnector_id' => 'Connector',
	'Class:PhysicalInterface/Attribute:interfaceconnector_id+' => '',
	'Class:PhysicalInterface/Attribute:interfaceconnector_name' => 'Naam connector',
	'Class:PhysicalInterface/Attribute:interfaceconnector_name+' => '',
	'Class:PhysicalInterface/Attribute:aggregatelink_id' => 'Aggregatielink',
	'Class:PhysicalInterface/Attribute:aggregatelink_id+' => 'Aggregatielink waarvan de interface deel uitmaakt',
	'Class:PhysicalInterface/Attribute:aggregatelink_name' => 'Naam aggregatielink',
	'Class:PhysicalInterface/Attribute:aggregatelink_name+' => '',
    'Class:PhysicalInterface/Attribute:networkmodule_id' => 'Netwerkmodule',
    'Class:PhysicalInterface/Attribute:networkmodule_id+' => 'Transceiver die in de interface geplaatst wordt',
    'Class:PhysicalInterface/Attribute:networkmodule_name' => 'Naam netwerkmodule',
    'Class:PhysicalInterface/Attribute:networkmodule_name+' => '',
));

//
// Class: NetworkDeviceVirtualInterface
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:NetworkDeviceVirtualInterface/Attribute:aggregatelink_id' => 'Aggregatielink',
    'Class:NetworkDeviceVirtualInterface/Attribute:aggregatelink_id+' => 'Aggregatielink waarvan de interface deel uitmaakt',
    'Class:NetworkDeviceVirtualInterface/Attribute:aggregatelink_name' => 'Naam aggregatielink',
    'Class:NetworkDeviceVirtualInterface/Attribute:aggregatelink_name+' => '',
));

//
// Class: VLAN
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:VLAN:baseinfo' => 'Algemene informatie',
	'Class:VLAN/Attribute:vlan_tag' => 'Tag',
	'Class:VLAN/Attribute:vlan_tag+' => 'Alleen een geheel getal',
	'Class:VLAN/Attribute:name' => 'Naam',
	'Class:VLAN/Attribute:name+' => '',
	'Class:VLAN/Attribute:status' => 'Status',
	'Class:VLAN/Attribute:status+' => '',
	'Class:VLAN/Attribute:status/Value:used' => 'In gebruik',
	'Class:VLAN/Attribute:status/Value:used+' => '',
	'Class:VLAN/Attribute:status/Value:unused' => 'Niet in gebruik',
	'Class:VLAN/Attribute:status/Value:unused+' => '',
	'Class:VLAN/Attribute:status/Value:reserved' => 'Gereserveerd',
	'Class:VLAN/Attribute:status/Value:reserved+' => '',
	'Class:VLAN/Attribute:type' => 'Type',
	'Class:VLAN/Attribute:type+' => '',
	'Class:VLAN/Attribute:type/Value:port_based' => 'Poortgebaseerd',
	'Class:VLAN/Attribute:type/Value:port_based+' => '',
	'Class:VLAN/Attribute:type/Value:mac_based' => 'Gebaseerd op MAC-adres',
	'Class:VLAN/Attribute:type/Value:mac_based+' => '',
	'Class:VLAN/Attribute:type/Value:network_based' => 'Netwerkgebaseerd',
	'Class:VLAN/Attribute:type/Value:network_based+' => '',
	'Class:VLAN/Attribute:type/Value:protocol_based' => 'Protocolgebaseerd',
	'Class:VLAN/Attribute:type/Value:protocol_based+' => '',
	'Class:VLAN/Attribute:aggregatelinks_list' => 'Aggregatielinks',
	'Class:VLAN/Attribute:aggregatelinks_list+' => 'Lijst van alle aggregatielinks die aan dit VLAN gekoppeld zijn',
));

//
// Class: SnmpCredentials
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:SnmpCredentials' => 'SNMP-inloggegevens',
	'SnmpCredentials:baseinfo' => 'Algemene informatie',
	'SnmpCredentials:v1-v2c' => 'SNMP V1 / V2c',
	'SnmpCredentials:v3' => 'SNMP V3',
	'Class:SnmpCredentials/Attribute:auth_passphrase' => 'Authenticatiewachtwoordzin',
	'Class:SnmpCredentials/Attribute:auth_passphrase+' => 'De wachtwoordzin die samen met het authenticatieprotocol gebruikt wordt.',
	'Class:SnmpCredentials/Attribute:auth_protocol' => 'Authenticatieprotocol',
	'Class:SnmpCredentials/Attribute:auth_protocol+' => '',
	'Class:SnmpCredentials/Attribute:auth_protocol/Value:md5' => 'MD5',
	'Class:SnmpCredentials/Attribute:auth_protocol/Value:sha' => 'SHA',
	'Class:SnmpCredentials/Attribute:auth_protocol/Value:hmac_sha_2' => 'HMAC-SHA-2',
	'Class:SnmpCredentials/Attribute:community' => 'Community',
	'Class:SnmpCredentials/Attribute:community+' => 'Bekende V1- en V2-communitystring',
	'Class:SnmpCredentials/Attribute:context_name' => 'Contextnaam',
	'Class:SnmpCredentials/Attribute:context_name+' => 'String die een verzameling informatie identificeert die toegankelijk is voor een SNMP-entiteit.',
	'Class:SnmpCredentials/Attribute:description' => 'Omschrijving',
	'Class:SnmpCredentials/Attribute:description+' => '',
	'Class:SnmpCredentials/Attribute:device_list' => 'Apparaten',
	'Class:SnmpCredentials/Attribute:device_list+' => 'Apparaten die deze inloggegevens gebruiken.',
	'Class:SnmpCredentials/Attribute:name' => 'Naam',
	'Class:SnmpCredentials/Attribute:name+' => 'String die gebruikt wordt om het object te benoemen',
	'Class:SnmpCredentials/Attribute:org_id' => 'Organisatie',
	'Class:SnmpCredentials/Attribute:org_id+' => 'Organisatie waartoe de inloggegevens behoren',
	'Class:SnmpCredentials/Attribute:priv_passphrase' => 'Privacywachtwoordzin',
	'Class:SnmpCredentials/Attribute:priv_passphrase+' => 'De wachtwoordzin die samen met het privacyprotocol gebruikt wordt.',
	'Class:SnmpCredentials/Attribute:priv_protocol' => 'Privacyprotocol',
	'Class:SnmpCredentials/Attribute:priv_protocol+' => '',
	'Class:SnmpCredentials/Attribute:priv_protocol/Value:aes' => 'AES',
	'Class:SnmpCredentials/Attribute:priv_protocol/Value:aes+' => 'CFB_AES_128-protocol',
	'Class:SnmpCredentials/Attribute:priv_protocol/Value:des' => 'DES',
	'Class:SnmpCredentials/Attribute:priv_protocol/Value:des+' => 'CBC_DES-protocol',
	'Class:SnmpCredentials/Attribute:security_level' => 'Beveiligingsniveau',
	'Class:SnmpCredentials/Attribute:security_level+' => 'Keuze van het user-based security model (USM). Indien leeg, vallen de inloggegevens terug op de SNMP V1 / V2c-communitystring.',
	'Class:SnmpCredentials/Attribute:security_level/Value:authNoPriv' => 'AuthNoPriv',
	'Class:SnmpCredentials/Attribute:security_level/Value:authNoPriv+' => 'Communicatie met authenticatie en zonder privacy',
	'Class:SnmpCredentials/Attribute:security_level/Value:authPriv' => 'AuthPriv',
	'Class:SnmpCredentials/Attribute:security_level/Value:authPriv+' => 'Communicatie met authenticatie en privacy',
	'Class:SnmpCredentials/Attribute:security_level/Value:noAuthNoPriv' => 'NoAuthNoPriv',
	'Class:SnmpCredentials/Attribute:security_level/Value:noAuthNoPriv+' => 'Communicatie zonder authenticatie en privacy',
	'Class:SnmpCredentials/Attribute:security_name' => 'Beveiligingsnaam',
	'Class:SnmpCredentials/Attribute:security_name+' => 'String die de principal vertegenwoordigt namens wie diensten geleverd worden of verwerking plaatsvindt.',
));

//
// Class: NetworkFlowCapacity
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:NetworkFlowCapacity' => 'Stroomcapaciteit',
	'Class:NetworkFlowCapacity+' => 'Geeft aan hoe groot pakketten of bursts in een netwerkstroom mogen zijn',
	'Class:NetworkFlowCapacity/Attribute:description' => 'Omschrijving',
	'Class:NetworkFlowCapacity/Attribute:description+' => '',
	'Class:NetworkFlowCapacity/Attribute:networkflows_list' => 'Netwerkstromen',
	'Class:NetworkFlowCapacity/Attribute:networkflows_list+' => 'Lijst van netwerkstromen die deze capaciteit bieden',
));

//
// Class: NetworkFlow
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:NetworkFlow' => 'Netwerkstroom',
	'Class:NetworkFlow+' => '',
	'Class:NetworkFlow/Name' => '%1$s - %2$s / %3$s - %4$s / %5$s',
	'Class:NetworkFlow:baseinfo' => 'Algemene informatie',
    'Class:NetworkFlow:moreinfo' => 'Meer informatie',
    'Class:NetworkFlow:source' => 'Bron',
    'Class:NetworkFlow:destination' => 'Bestemming',
	'Class:NetworkFlow/Attribute:name' => 'Algemene naam',
	'Class:NetworkFlow/Attribute:name+' => 'Geeft de netwerkstroom een gebruiksvriendelijkere of meer bedrijfsgerichte naam.',
	'Class:NetworkFlow/Attribute:org_id' => 'Organisatie',
	'Class:NetworkFlow/Attribute:org_id+' => 'Organisatie waartoe de netwerkstroom behoort',
	'Class:NetworkFlow/Attribute:org_name' => 'Naam organisatie',
	'Class:NetworkFlow/Attribute:org_name+' => '',
	'Class:NetworkFlow/Attribute:protocol' => 'Protocol',
	'Class:NetworkFlow/Attribute:protocol+' => '',
	'Class:NetworkFlow/Attribute:protocol/Value:UDP' => 'UDP',
	'Class:NetworkFlow/Attribute:protocol/Value:UDP+' => 'UDP-protocol',
	'Class:NetworkFlow/Attribute:protocol/Value:TCP' => 'TCP',
	'Class:NetworkFlow/Attribute:protocol/Value:TCP+' => 'TCP-protocol',
	'Class:NetworkFlow/Attribute:protocol/Value:UDP/TCP' => 'UDP/TCP',
	'Class:NetworkFlow/Attribute:protocol/Value:UDP/TCP+' => 'UDP- of TCP-protocol',
	'Class:NetworkFlow/Attribute:protocol/Value:Other' => 'Overig',
	'Class:NetworkFlow/Attribute:protocol/Value:Other+' => 'Ander protocol',
	'Class:NetworkFlow/Attribute:source_port' => 'Bronpoort',
	'Class:NetworkFlow/Attribute:source_port+' => '',
	'Class:NetworkFlow/Attribute:dest_port' => 'Bestemmingspoort',
	'Class:NetworkFlow/Attribute:dest_port+' => '',
	'Class:NetworkFlow/Attribute:source_ci_id' => 'Bron-CI',
	'Class:NetworkFlow/Attribute:source_ci_id+' => 'Functioneel CI waar de stroom vandaan komt',
	'Class:NetworkFlow/Attribute:source_ci_name' => 'Naam van het bron-CI',
	'Class:NetworkFlow/Attribute:source_ci_name+' => '',
	'Class:NetworkFlow/Attribute:dest_ci_id' => 'Bestemmings-CI',
	'Class:NetworkFlow/Attribute:dest_ci_id+' => 'Functioneel CI waar de stroom aankomt',
	'Class:NetworkFlow/Attribute:dest_ci_name' => 'Naam van het bestemmings-CI',
	'Class:NetworkFlow/Attribute:dest_ci_name+' => '',
    'Class:NetworkFlow/Attribute:source_ipaddress_id' => 'Bron-IP',
    'Class:NetworkFlow/Attribute:source_ipaddress_id+' => 'IP-adres waar de stroom vandaan komt',
    'Class:NetworkFlow/Attribute:source_ipaddress_fqdn' => 'FQDN bron-IP',
    'Class:NetworkFlow/Attribute:source_ipaddress_fqdn+' => 'FQDN van het bron-IP-adres',
    'Class:NetworkFlow/Attribute:dest_ipaddress_id' => 'Bestemmings-IP',
    'Class:NetworkFlow/Attribute:dest_ipaddress_id+' => 'IP-adres waar de stroom aankomt',
    'Class:NetworkFlow/Attribute:dest_ipaddress_fqdn' => 'FQDN bestemmings-IP',
    'Class:NetworkFlow/Attribute:dest_ipaddress_fqdn+' => 'FQDN van het bestemmings-IP-adres',
	'Class:NetworkFlow/Attribute:status' => 'Status',
	'Class:NetworkFlow/Attribute:status+' => '',
	'Class:NetworkFlow/Attribute:status/Value:production' => 'Productie',
	'Class:NetworkFlow/Attribute:status/Value:production+' => '',
	'Class:NetworkFlow/Attribute:status/Value:implementation' => 'Implementatie',
	'Class:NetworkFlow/Attribute:status/Value:implementation+' => '',
	'Class:NetworkFlow/Attribute:status/Value:obsolete' => 'Verouderd',
	'Class:NetworkFlow/Attribute:status/Value:obsolete+' => '',
	'Class:NetworkFlow/Attribute:move2production' => 'Datum ingebruikname',
	'Class:NetworkFlow/Attribute:move2production+' => '',
	'Class:NetworkFlow/Attribute:description' => 'Omschrijving',
	'Class:NetworkFlow/Attribute:description+' => '',
	'Class:NetworkFlow/Attribute:business_criticity' => 'Bedrijfskritisch',
	'Class:NetworkFlow/Attribute:business_criticity+' => '',
	'Class:NetworkFlow/Attribute:business_criticity/Value:low' => 'Laag',
	'Class:NetworkFlow/Attribute:business_criticity/Value:low+' => '',
	'Class:NetworkFlow/Attribute:business_criticity/Value:medium' => 'Normaal',
	'Class:NetworkFlow/Attribute:business_criticity/Value:medium+' => '',
	'Class:NetworkFlow/Attribute:business_criticity/Value:high' => 'Hoog',
	'Class:NetworkFlow/Attribute:business_criticity/Value:high+' => '',
	'Class:NetworkFlow/Attribute:networkflowcapacity_id' => 'Capaciteit',
	'Class:NetworkFlow/Attribute:networkflowcapacity_id+' => 'Maximale grootte van pakketten of bursts',
	'Class:NetworkFlow/Attribute:interfacespeed_id' => 'Bandbreedte',
	'Class:NetworkFlow/Attribute:interfacespeed_id+' => 'Maximaal beschikbare snelheid',
));

//
// Class: NetworkModule
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:NetworkModule' => 'Netwerkmodule',
    'Class:NetworkModule+' => 'Insteekbare transceiver die in een fysieke interface geplaatst kan worden',
    'Class:NetworkModule:baseinfo' => 'Algemene informatie',
    'Class:NetworkModule:moreinfo' => 'Meer informatie',
    'Class:NetworkModule:Date' => 'Datums',
    'Class:NetworkModule:otherinfo' => 'Technische details',
    'Class:NetworkModule/Attribute:description' => 'Omschrijving',
    'Class:NetworkModule/Attribute:description+' => '',
    'Class:NetworkModule/Attribute:connectableci_id' => 'Apparaat',
    'Class:NetworkModule/Attribute:connectableci_id+' => 'Apparaat met de interface waarin de module geplaatst is',
    'Class:NetworkModule/Attribute:connectableci_name' => 'Naam apparaat',
    'Class:NetworkModule/Attribute:connectableci_name+' => '',
    'Class:NetworkModule/Attribute:physicalinterface_id' => 'Fysieke interface',
    'Class:NetworkModule/Attribute:physicalinterface_id+' => 'Interface waarin de module geplaatst is',
    'Class:NetworkModule/Attribute:physicalinterface_name' => 'Naam fysieke interface',
    'Class:NetworkModule/Attribute:physicalinterface_name+' => '',
    'Class:NetworkModule/Attribute:physicalinterface_speed' => 'Snelheid fysieke interface',
    'Class:NetworkModule/Attribute:physicalinterface_speed+' => 'Snelheid waarop de fysieke interface kan werken',
    'Class:NetworkModule/Attribute:networkmoduletype_id' => 'Moduletype',
    'Class:NetworkModule/Attribute:networkmoduletype_id+' => '',
    'Class:NetworkModule/Attribute:networkmoduletype_name' => 'Naam module',
    'Class:NetworkModule/Attribute:networkmoduletype_name+' => '',
    'Class:NetworkModule/Attribute:max_data_rate' => 'Max. datasnelheid',
    'Class:NetworkModule/Attribute:max_data_rate+' => 'Snelheid waarop de module kan werken',
));

//
// Class: NetworkModuleType
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:NetworkModuleType' => 'Type netwerkmodule',
    'Class:NetworkModuleType+' => '',
    'Class:NetworkModuleType:baseinfo' => 'Algemene informatie',
    'Class:NetworkModuleType:opticalinfo' => 'Optische details',
    'Class:NetworkModuleType/Attribute:form_factor' => 'Vormfactor',
    'Class:NetworkModuleType/Attribute:form_factor+' => '',
    'Class:NetworkModuleType/Attribute:form_factor/Value:integrated' => 'Geïntegreerd',
    'Class:NetworkModuleType/Attribute:form_factor/Value:integrated+' => '',
    'Class:NetworkModuleType/Attribute:form_factor/Value:sfp' => 'SFP',
    'Class:NetworkModuleType/Attribute:form_factor/Value:sfp+' => 'Small form-factor pluggable',
    'Class:NetworkModuleType/Attribute:form_factor/Value:sfp_plus' => 'SFP+',
    'Class:NetworkModuleType/Attribute:form_factor/Value:sfp_plus+' => 'Enhanced small form-factor pluggable',
    'Class:NetworkModuleType/Attribute:form_factor/Value:osfp' => 'OSFP',
    'Class:NetworkModuleType/Attribute:form_factor/Value:osfp+' => 'Octal small form-factor pluggable',
    'Class:NetworkModuleType/Attribute:form_factor/Value:qsfp' => 'QSFP',
    'Class:NetworkModuleType/Attribute:form_factor/Value:qsfp+' => 'Quad small form-factor pluggable',
    'Class:NetworkModuleType/Attribute:form_factor/Value:qsfp_plus' => 'QSFP+',
    'Class:NetworkModuleType/Attribute:form_factor/Value:qsfp_plus+' => 'Enhanced quad small form-factor pluggable',
    'Class:NetworkModuleType/Attribute:form_factor/Value:xfp' => 'XFP',
    'Class:NetworkModuleType/Attribute:form_factor/Value:xfp+' => '10 gigabit small form-factor pluggable',
    'Class:NetworkModuleType/Attribute:form_factor/Value:gbic' => 'GBIC',
    'Class:NetworkModuleType/Attribute:form_factor/Value:gbic+' => 'Gigabit interface converter',
    'Class:NetworkModuleType/Attribute:form_factor/Value:minigbic' => 'Mini-GBIC',
    'Class:NetworkModuleType/Attribute:form_factor/Value:minigbic+' => 'Mini gigabit interface converter',
    'Class:NetworkModuleType/Attribute:form_factor/Value:other' => 'Overig',
    'Class:NetworkModuleType/Attribute:form_factor/Value:other+' => '',
    'Class:NetworkModuleType/Attribute:description' => 'Omschrijving',
    'Class:NetworkModuleType/Attribute:description+' => '',
    'Class:NetworkModuleType/Attribute:interfacespeed_id' => 'Snelheid',
    'Class:NetworkModuleType/Attribute:interfacespeed_id+' => '',
    'Class:NetworkModuleType/Attribute:interfacespeed_name' => 'Naam snelheid',
    'Class:NetworkModuleType/Attribute:interfacespeed_name+' => '',
    'Class:NetworkModuleType/Attribute:interfaceconnector_id' => 'Connector',
    'Class:NetworkModuleType/Attribute:interfaceconnector_id+' => '',
    'Class:NetworkModuleType/Attribute:interfaceconnector_name' => 'Naam connector',
    'Class:NetworkModuleType/Attribute:interfaceconnector_name+' => '',
    'Class:NetworkModuleType/Attribute:optical_reach' => 'Optisch bereik',
    'Class:NetworkModuleType/Attribute:optical_reach+' => '',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:sr' => 'SR',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:sr+' => 'Short Reach (kort bereik)',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:lr' => 'LR',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:lr+' => 'Long Reach (lang bereik)',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:lrm' => 'LRM',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:lrm+' => 'Long Reach Mode (modus lang bereik)',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:er' => 'ER',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:er+' => 'Extended Reach (uitgebreid bereik)',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:xr' => 'XR',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:xr+' => '',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:zr' => 'ZR',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:zr+' => 'Extended Reach - niet-officieel formaat',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:dwdm' => 'DWDM',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:dwdm+' => 'Dense WDM',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:cwdm' => 'CWDM',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:cwdm+' => 'Coarse WDM',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:other' => 'Overig',
    'Class:NetworkModuleType/Attribute:optical_reach/Value:other+' => '',
    'Class:NetworkModuleType/Attribute:wltx' => 'TX-lambda',
    'Class:NetworkModuleType/Attribute:wltx+' => 'Golflengte, of TX-golflengte bij bidirectionele modules',
    'Class:NetworkModuleType/Attribute:wlrx' => 'RX-lambda',
    'Class:NetworkModuleType/Attribute:wlrx+' => 'RX-golflengte bij bidirectionele modules',
    'Class:NetworkModuleType/Attribute:networkmodules_list' => 'Netwerkmodules',
    'Class:NetworkModuleType/Attribute:networkmodules_list+' => 'Lijst van alle netwerkmodules van dit type',
    'NetworkModuleType:Overview:NetworkModules' => 'Lijst van alle netwerkmodules van dit type',
));

//
// Class: VPNLink
//
Dict::Add('NL NL', 'Dutch', 'Nederlands', aEntries: array(
    'Class:VPNLink' => 'VPN-verbinding',
    'Class:VPNLink+' => '',
    'Class:VPNLink:baseinfo' => 'Algemene informatie',
    'Class:VPNLink:admininfo' => 'Administratieve informatie',
    'Class:VPNLink:locationinfo' => 'Eindpunten',
    'Class:VPNLink:networkinfo' => 'Netwerkinformatie',
    'Class:VPNLink:dateinfo' => 'Datuminformatie',
    'Class:VPNLink/Attribute:status' => 'Status',
    'Class:VPNLink/Attribute:status+' => '',
    'Class:VPNLink/Attribute:remote_org_id' => 'Externe organisatie',
    'Class:VPNLink/Attribute:remote_org_id+' => 'Organisatie waartoe de externe locatie behoort',
    'Class:VPNLink/Attribute:local_location_id' => 'Lokale locatie',
    'Class:VPNLink/Attribute:local_location_id+' => 'Locatie aan het lokale uiteinde van de verbinding',
    'Class:VPNLink/Attribute:remote_location_id' => 'Externe locatie',
    'Class:VPNLink/Attribute:remote_location_id+' => 'Locatie aan het externe uiteinde van de verbinding',
    'Class:VPNLink/Attribute:local_device_id' => 'Lokaal apparaat',
    'Class:VPNLink/Attribute:local_device_id+' => 'Datacenterapparaat aan het lokale uiteinde van de verbinding',
    'Class:VPNLink/Attribute:remote_device_id' => 'Extern apparaat',
    'Class:VPNLink/Attribute:remote_device_id+' => 'Aansluitbaar CI aan het externe uiteinde van de verbinding',
    'Class:VPNLink/Attribute:type' => 'VPN-type',
    'Class:VPNLink/Attribute:type+' => '',
    'Class:VPNLink/Attribute:type/Value:remote_access' => 'Externe toegang',
    'Class:VPNLink/Attribute:type/Value:remote_access+' => '',
    'Class:VPNLink/Attribute:type/Value:site_to_site' => 'Site-to-site',
    'Class:VPNLink/Attribute:type/Value:site_to_site+' => '',
    'Class:VPNLink/Attribute:reference' => 'Referentie',
    'Class:VPNLink/Attribute:reference+' => '',
    'Class:VPNLink/Attribute:purchase_date' => 'Besteldatum',
    'Class:VPNLink/Attribute:purchase_date+' => '',
    'Class:VPNLink/Attribute:renewal_date' => 'Verlengingsdatum',
    'Class:VPNLink/Attribute:renewal_date+' => '',
    'Class:VPNLink/Attribute:decommissioning_date' => 'Datum buitengebruikstelling',
    'Class:VPNLink/Attribute:decommissioning_date+' => '',
    'Class:VPNLink/Attribute:srcsubnet_id' => 'Bronsubnet',
    'Class:VPNLink/Attribute:srcsubnet_id+' => '',
    'Class:VPNLink/Attribute:destsubnet_id' => 'Bestemmingssubnet',
    'Class:VPNLink/Attribute:destsubnet_id+' => '',
    'Class:VPNLink/Attribute:protocol_id' => 'Protocol',
    'Class:VPNLink/Attribute:protocol_id+' => '',
    'Class:VPNLink/Attribute:encryption' => 'Versleuteling',
    'Class:VPNLink/Attribute:encryption+' => '',
    'Class:VPNLink/Attribute:encryption/Value:des3' => '3DES',
    'Class:VPNLink/Attribute:encryption/Value:des3+' => '',
    'Class:VPNLink/Attribute:encryption/Value:aes128' => 'AES-128',
    'Class:VPNLink/Attribute:encryption/Value:aes128+' => '',
    'Class:VPNLink/Attribute:encryption/Value:aes256' => 'AES-256',
    'Class:VPNLink/Attribute:encryption/Value:aes256+' => '',
));

//
// Class: VPNProtocol
//
Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:VPNProtocol' => 'VPN-protocol',
    'Class:VPNProtocol+' => '',
    'Class:VPNProtocol/Attribute:description' => 'Omschrijving',
    'Class:VPNProtocol/Attribute:description+' => '',
    'Class:VPNProtocol/Attribute:vpnlinks_list' => 'VPN-verbindingen',
    'Class:VPNProtocol/Attribute:vpnlinks_list+' => 'Alle VPN-verbindingen die dit protocol gebruiken',
));

//
// Menus & actions
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Menu:NetworkMgmtExtended:Typology' => 'Configuratie netwerktypologie',
	'Relation:networkflow/Description' => 'Schema netwerkstromen',
	'Relation:networkflow/DownStream' => 'Uitgaande stroom...',
	'Relation:networkflow/DownStream+' => 'Schema uitgaande netwerkstromen',
	'Relation:networkflow/UpStream' => 'Inkomende stroom...',
	'Relation:networkflow/UpStream+' => 'Schema inkomende netwerkstromen',

    'UI:NetworkMgmtExtended:Action:CreateOrUpdate:PhysicalInterface:PointToConnectorAndModule' => 'Een fysieke interface kan niet tegelijk aan een interfaceconnector EN een netwerkmodule gekoppeld worden!',
));
