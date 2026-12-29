<?php

namespace App\Support;

/**
 * Calcul des prix : comptant, paiement progressif (crédit) et épargne-achat.
 *
 * Toute la logique de prix du site passe par cette classe. Le même calcul
 * est repris en JavaScript (public/js/app.js) pour l'affichage en direct ;
 * le serveur recalcule toujours le plan au moment de la commande.
 */
class Pricing
{
    public static function config(): array
    {
        return config('ahma.credit');
    }

    public static function arrondiSup(float $montant, int $pas): int
    {
        return (int) (ceil(round($montant / $pas, 6)) * $pas);
    }

    /** Le paiement progressif est-il proposé pour ce montant ? */
    public static function creditPossible(int $montant): bool
    {
        return $montant >= (int) self::config()['montant_minimum'];
    }

    /** Prix total à crédit pour une durée donnée (prix comptant + majoration). */
    public static function prixCredit(int $prixComptant, int $duree): int
    {
        $taux = self::config()['majorations'][$duree] ?? 0;

        return self::arrondiSup($prixComptant * (1 + $taux), 500);
    }

    /**
     * Plan de paiement progressif complet.
     *
     * @return array{duree:int,rythme:string,apport_pct:int,comptant:int,total:int,frais:int,apport:int,reste:int,echeance:int,nombre:int,derniere:int}
     */
    public static function plan(int $prixComptant, ?int $apportPct = null, ?int $duree = null, ?string $rythme = null): array
    {
        $c = self::config();
        $apportPct = in_array($apportPct, $c['apports'], true) ? $apportPct : (int) $c['apport_defaut'];
        $duree = isset($c['majorations'][$duree]) ? $duree : (int) $c['duree_defaut'];
        $rythme = isset($c['rythmes'][$rythme]) ? $rythme : $c['rythme_defaut'];
        $r = $c['rythmes'][$rythme];

        $total = self::prixCredit($prixComptant, $duree);
        $apport = min($total, self::arrondiSup($total * $apportPct / 100, 500));
        $reste = $total - $apport;

        $prevu = max(1, (int) round($duree * $r['par_mois']));
        $echeance = $reste > 0 ? self::arrondiSup($reste / $prevu, (int) $r['arrondi']) : 0;
        $nombre = $reste > 0 ? (int) ceil($reste / $echeance) : 0;
        $derniere = $reste > 0 ? $reste - $echeance * ($nombre - 1) : 0;

        return [
            'duree' => $duree,
            'rythme' => $rythme,
            'apport_pct' => $apportPct,
            'comptant' => $prixComptant,
            'total' => $total,
            'frais' => $total - $prixComptant,
            'apport' => $apport,
            'reste' => $reste,
            'echeance' => $echeance,
            'nombre' => $nombre,
            'derniere' => $derniere,
        ];
    }

    /** Échéance « à partir de » affichée sur les cartes produits. */
    public static function aPartirDe(int $prixComptant, ?string $rythme = null): int
    {
        $v = self::config()['vitrine'];

        return self::plan($prixComptant, (int) $v['apport'], (int) $v['duree'], $rythme)['echeance'];
    }

    /** Épargne-achat : montant à atteindre pour être livré, et solde restant. */
    public static function epargne(int $prixComptant): array
    {
        $seuil = self::arrondiSup($prixComptant * (float) config('ahma.epargne.seuil_livraison'), 500);
        $seuil = min($seuil, $prixComptant);

        return [
            'total' => $prixComptant,
            'seuil' => $seuil,
            'solde' => $prixComptant - $seuil,
            'premier_versement' => min($prixComptant, (int) config('ahma.epargne.premier_versement')),
        ];
    }

    /** Réglages transmis au JavaScript de la page (calcul en direct). */
    public static function pourJs(): array
    {
        $c = self::config();

        return [
            'majorations' => $c['majorations'],
            'apports' => $c['apports'],
            'rythmes' => $c['rythmes'],
            'minimum' => (int) $c['montant_minimum'],
            'vitrine' => $c['vitrine'],
        ];
    }
}
