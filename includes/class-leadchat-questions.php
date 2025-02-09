<?php
/**
 * Perguntas: padrões, armazenamento e sanitização.
 *
 * @package LeadChat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LeadChat_Questions {

	const OPTION  = 'leadchat_questions';
	const TYPES   = array( 'choice', 'text', 'contact' );
	const LAYOUTS = array( 'list', 'grid' );

	/** Fluxo genérico de qualificação, com uma pergunta condicional de exemplo. */
	public static function defaults() {
		$always = array( 'key' => '', 'value' => '' );

		return array(
			array(
				'id'        => 'objetivo',
				'type'      => 'choice',
				'question'  => 'Como podemos te ajudar?',
				'layout'    => 'list',
				'condition' => $always,
				'options'   => array(
					array( 'label' => '🛒 Quero contratar ou comprar', 'value' => 'Contratar' ),
					array( 'label' => '💬 Tenho uma dúvida', 'value' => 'Dúvida' ),
					array( 'label' => '🛠️ Preciso de suporte', 'value' => 'Suporte' ),
					array( 'label' => '🤝 Parcerias', 'value' => 'Parceria' ),
				),
			),
			array(
				'id'        => 'prazo',
				'type'      => 'choice',
				'question'  => 'Para quando você precisa?',
				'layout'    => 'list',
				'condition' => array( 'key' => 'objetivo', 'value' => 'Contratar' ),
				'options'   => array(
					array( 'label' => '⚡ Com urgência', 'value' => 'Urgente' ),
					array( 'label' => '📅 Ainda este mês', 'value' => 'Este mês' ),
					array( 'label' => '🗓️ Nos próximos meses', 'value' => 'Próximos meses' ),
					array( 'label' => '🔍 Só estou pesquisando', 'value' => 'Pesquisando' ),
				),
			),
			array(
				'id'        => 'orcamento',
				'type'      => 'choice',
				'question'  => 'Qual faixa de investimento você imagina?',
				'layout'    => 'list',
				'condition' => array( 'key' => 'objetivo', 'value' => 'Contratar' ),
				'options'   => array(
					array( 'label' => 'Até R$ 1.000', 'value' => 'Até R$ 1.000' ),
					array( 'label' => 'R$ 1.000 a R$ 5.000', 'value' => 'R$ 1.000 - R$ 5.000' ),
					array( 'label' => 'R$ 5.000 a R$ 20.000', 'value' => 'R$ 5.000 - R$ 20.000' ),
					array( 'label' => 'Acima de R$ 20.000', 'value' => '> R$ 20.000' ),
					array( 'label' => '💬 Prefiro conversar', 'value' => 'Prefiro conversar' ),
				),
			),
			array(
				'id'        => 'origem',
				'type'      => 'choice',
				'question'  => 'Como você nos conheceu?',
				'layout'    => 'grid',
				'condition' => $always,
				'options'   => array(
					array( 'label' => '🔎 Google', 'value' => 'Google' ),
					array( 'label' => '📱 Redes sociais', 'value' => 'Redes sociais' ),
					array( 'label' => '🗣️ Indicação', 'value' => 'Indicação' ),
					array( 'label' => '✨ Outro', 'value' => 'Outro' ),
				),
			),
			array(
				'id'        => 'contato',
				'type'      => 'contact',
				'question'  => 'Perfeito! Para finalizarmos, deixe um contato 👇',
				'layout'    => 'list',
				'condition' => $always,
				'options'   => array(),
			),
		);
	}

	// Regra "mostrar quando": mesma lógica do front-end (conditionMet) e do envio.
	public static function condition_met( $q, $answers ) {
		$cond = isset( $q['condition'] ) ? (array) $q['condition'] : array();
		$key  = isset( $cond['key'] ) ? $cond['key'] : '';
		if ( '' === $key ) {
			return true;
		}
		return isset( $answers[ $key ] ) && (string) $answers[ $key ] === (string) $cond['value'];
	}

	/** Perguntas salvas; padrões só quando nunca se salvou nada. */
	public static function get() {
		$saved = get_option( self::OPTION, null );
		if ( ! is_array( $saved ) ) {
			return self::defaults();
		}
		return $saved;
	}

	public static function save( $questions ) {
		update_option( self::OPTION, self::sanitize( $questions ) );
	}

	/** Completa chaves faltantes e valida type/layout para render. */
	public static function normalize( $q ) {
		$q = wp_parse_args(
			(array) $q,
			array(
				'id'        => '',
				'type'      => 'choice',
				'question'  => '',
				'layout'    => 'list',
				'condition' => array(),
				'options'   => array(),
			)
		);
		$q['type']      = in_array( $q['type'], self::TYPES, true ) ? $q['type'] : 'choice';
		$q['layout']    = in_array( $q['layout'], self::LAYOUTS, true ) ? $q['layout'] : 'list';
		$q['condition'] = wp_parse_args( (array) $q['condition'], array( 'key' => '', 'value' => '' ) );
		$q['options']   = array_values( (array) $q['options'] );
		return $q;
	}

	/** Sanitiza as perguntas vindas do formulário do admin. */
	public static function sanitize( $raw ) {
		$clean    = array();
		$used_ids = array();

		if ( ! is_array( $raw ) ) {
			return $clean;
		}

		foreach ( $raw as $q ) {
			if ( empty( $q['question'] ) ) {
				continue;
			}

			$type = isset( $q['type'] ) && in_array( $q['type'], self::TYPES, true ) ? $q['type'] : 'choice';
			// nome, whatsapp, email… vêm do form de contato; um ID igual ganha sufixo.
			$taken = 'contact' === $type ? $used_ids : array_merge( $used_ids, LeadChat_Leads::CONTACT_KEYS );
			$id    = self::unique_id( $q, $taken );

			$used_ids[] = $id;

			$clean[] = array(
				'id'        => $id,
				'type'      => $type,
				'question'  => sanitize_text_field( $q['question'] ),
				'layout'    => ( isset( $q['layout'] ) && 'grid' === $q['layout'] ) ? 'grid' : 'list',
				'condition' => array(
					'key'   => isset( $q['condition']['key'] ) ? sanitize_key( $q['condition']['key'] ) : '',
					'value' => isset( $q['condition']['value'] ) ? sanitize_text_field( $q['condition']['value'] ) : '',
				),
				'options'   => 'choice' === $type ? self::sanitize_options( isset( $q['options'] ) ? $q['options'] : array() ) : array(),
			);
		}

		return $clean;
	}

	/** ID slug: o informado ou derivado do texto, tornado único. */
	private static function unique_id( $q, $used_ids ) {
		$id = isset( $q['id'] ) ? sanitize_key( $q['id'] ) : '';
		if ( '' === $id ) {
			$id = sanitize_key( sanitize_title( $q['question'] ) );
		}
		$id   = '' === $id ? 'q' : $id;
		$base = $id;
		$n    = 2;
		while ( in_array( $id, $used_ids, true ) ) {
			$id = $base . '_' . $n;
			$n++;
		}
		return $id;
	}

	private static function sanitize_options( $raw ) {
		$options = array();
		if ( ! is_array( $raw ) ) {
			return $options;
		}
		foreach ( $raw as $opt ) {
			$label = isset( $opt['label'] ) ? sanitize_text_field( $opt['label'] ) : '';
			$value = isset( $opt['value'] ) ? sanitize_text_field( $opt['value'] ) : '';
			if ( '' === $value ) {
				$value = $label;
			}
			if ( '' === $label && '' === $value ) {
				continue;
			}
			$options[] = array(
				'label' => '' === $label ? $value : $label,
				'value' => $value,
			);
		}
		return $options;
	}
}
