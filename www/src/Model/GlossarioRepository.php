<?php

namespace Model;

class GlossarioRepository
{
    // Termini in ordine alfabetico
    static function getTermini(): array
    {
        return [
            [
                'termine' => 'ANED',
                'definizione' => 'Associazione Nazionale Ex Deportati nei campi nazisti. Riunisce i sopravvissuti e i familiari dei deportati e ne custodisce la memoria.',
            ],
            [
                'termine' => 'Deportato',
                'definizione' => 'Persona arrestata e trasferita con la forza lontano da casa. Durante la seconda guerra mondiale migliaia di italiani furono deportati nei campi nazisti, per motivi politici o razziali.',
            ],
            [
                'termine' => 'IMI',
                'definizione' => 'Internati Militari Italiani: i soldati italiani catturati dai tedeschi dopo l\'8 settembre 1943 che, rifiutando di continuare a combattere al loro fianco, furono chiusi nei campi e costretti a lavorare.',
            ],
            [
                'termine' => 'Lager',
                'definizione' => 'Parola tedesca che indica il campo di prigionia. Sotto il nazismo i Lager furono luoghi di detenzione, lavoro forzato e sterminio.',
            ],
            [
                'termine' => 'Pietra d\'inciampo',
                'definizione' => 'Piccola targa di ottone posata nel marciapiede, di solito davanti all\'ultima casa scelta liberamente da una persona perseguitata dal nazifascismo. È un progetto dell\'artista tedesco Gunter Demnig.',
            ],
            [
                'termine' => 'Triangoli colorati',
                'definizione' => 'Contrassegni di stoffa cuciti sulla divisa dei prigionieri per indicare il motivo dell\'internamento: per esempio rosso per i politici, verde per i criminali comuni, rosa per gli omosessuali. Per gli ebrei si usava il giallo.',
            ],
        ];
    }
}
